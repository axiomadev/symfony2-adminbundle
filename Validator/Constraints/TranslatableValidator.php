<?php

namespace Axioma\AdminBundle\Validator\Constraints;

use Doctrine\Common\Persistence\ObjectManager;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\DependencyInjection\ContainerInterface;

use Doctrine\Common\Annotations\FileCacheReader;
use Doctrine\Common\Annotations\AnnotationReader;
use ReflectionProperty;
use Axioma\AdminBundle\Annotation\TranslatableFieldAnnotation;
use Doctrine\Common\Util\Debug;
use Gedmo\Mapping\ExtensionMetadataFactory;
use Gedmo\Mapping\Annotation\Slug as Slug;
use Axioma\AdminBundle\EventListener\GenerateSlugForTranslations;

class TranslatableValidator extends ConstraintValidator
{
    /**
     * @var \Symfony\Component\DependencyInjection\ContainerInterface
     */
    private $container;

    /**
     * Slug Source Field
     *
     * @var
     */
    protected $slugSourceField;

    /**
     * Flag Uniq slug
     *
     * @var
     */
    protected $slugUniq;

    /**
     * Error Count
     *
     * @var int
     */
    protected $error;

    /**
     * @var array Error Fileds, locales
     */
    protected $errorField = [];

    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
        $this->error = (int) 0;
    }

    /**
     * {@inheritDoc}
     */
    public function validate($entity, Constraint $constraint)
    {
        //Define Annotation Reader
        $reader = new AnnotationReader();
        $properties = $this->container->get('doctrine')->getManager()->getClassMetadata(
            get_class($entity)
        )->getFieldNames();

        $className = explode('\\', get_class($entity));
        $className = end($className);

        foreach ($properties as $property) {

            //Read Fetch Annotations, get Source image field if exists
            foreach ($reader->getPropertyAnnotations(
                new ReflectionProperty(get_class($entity), $property)
            ) as $annotation) {
                if ($annotation instanceof TranslatableFieldAnnotation) {
                    if ($annotation->notNull) {
                        foreach ($entity->getTranslations() as $translations) {
                            if ($translations->getField() === $property && $translations->getContent() == null) {
                                $this->error++;
                                $this->errorField[] = ['locale' => $translations->getLocale(), 'field' => $property];
                            }
                        }
                    }
                    // Check if Slug must be uniq
                    if ($annotation->uniqSlug) {
                        $this->slugUniq = true;
                    }

                }
                // Get Slug source field
                if ($annotation instanceof Slug) {
                    $slugField = $annotation->fields;
                    $this->slugSourceField = $slugField[0];
                }
            }
        }

        if ($this->slugUniq && $this->slugSourceField) {
            $this->checkUniqSlug($entity, $constraint);
        }

        // If got errors add message
        if ($this->error > 0) {
            foreach (($this->errorField) as $value) {
                $toTrans = 'admin.' . lcfirst($className) . '.' . $value['field'];
                $transFieldName = $this->container->get('translator')->trans($toTrans);

                $this->context->addViolationAt(
                    $value['field'],
                    $constraint->notNullMessage,
                    [
                        '%transFieldName%' => $transFieldName,
                        '%locale%'         => $value['locale']
                    ]
                );
            }
        }

    }

    /**
     * Check if slug exists
     * If slug null function generate slug form sourceField, and check if slug exists
     *
     * @param $entity
     * @param $constraint
     */
    protected function checkUniqSlug($entity, $constraint)
    {
        foreach ($entity->getTranslations() as $translation) {
            if ($translation->getField() == 'slug') {
                $slug[$translation->getLocale()] = $translation->getContent();

            }
        }

        foreach ($slug as $locale => $content) {
            $entityRepository = $this->container->get('doctrine')->getManager()->getRepository(get_class($entity));
            if ($content === null) {
                $slugContent = GenerateSlugForTranslations::transliteration(
                    GenerateSlugForTranslations::getTitleForSlug(
                        $entity->getTranslations(),
                        $locale,
                        $this->slugSourceField
                    )
                );

                if ($this->getSlug($entityRepository, $slugContent, 'slug', $entity->getId(), $locale)) {
                    $this->context->addViolation(
                        $constraint->uniqSlug,
                        [
                            '%locale%' => $locale,
                            '%slug%'   => $slugContent
                        ]
                    );
                }

            } else {
                $slugContent = GenerateSlugForTranslations::transliteration($content);

                $result = $this->getSlug($entityRepository, $slugContent, 'slug', $entity->getId(), $locale);

                if ($result !== null) {
                    $this->context->addViolation(
                        $constraint->uniqSlug,
                        [
                            '%locale%' => $locale,
                            '%slug%'   => $slugContent
                        ]
                    );
                }

            }
        }
    }

    /**
     * Check if slug exists
     *
     * @param $entityRepository
     * @param $slug
     * @param $slugField
     * @param $id
     * @param $locale
     *
     * @return mixed
     */
    protected function getSlug($entityRepository, $slug, $slugField, $id, $locale)
    {
        $qb = $entityRepository->createQueryBuilder('e')
            ->select('e')
            ->leftJoin('e.translations', 't')
            ->andWhere('t.field = :slugField')
            ->andWhere('t.locale = :locale')
            ->andWhere('t.content = :slug')
            ->setParameters(['slug' => $slug, 'slugField' => $slugField, 'locale' => $locale]);
        if ($id) {
            $qb->andWhere('e.id != :id')
                ->setParameter('id', $id);
        }

        try {
            return $qb->getQuery()
                ->getOneOrNullResult();
        } catch (\Doctrine\ORM\NonUniqueResultException $e) {
            return false;
        }

    }

}

