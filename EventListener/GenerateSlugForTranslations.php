<?php
namespace Axioma\AdminBundle\EventListener;

use Doctrine\Common\EventSubscriber;
use Doctrine\Common\Persistence\ObjectManager;
use Doctrine\ORM\Event\onFlushEventArgs;
use Doctrine\Common\EventArgs;
use Gedmo\Sluggable\SluggableListener;
use Doctrine\ORM\UnitOfWork;
use Doctrine\Common\Util\Debug;

class GenerateSlugForTranslations extends SluggableListener implements EventSubscriber
{
    protected $slugSource;
    protected $enableSlugTranslations;

    /**
     * Constructor
     *
     * @param bool $enableSlugTranslations
     */
    public function __construct($enableSlugTranslations = true)
    {
        $this->enableSlugTranslations = (bool) $enableSlugTranslations;
    }

    /**
     * @return array
     */
    public function getSubscribedEvents()
    {
        $events = [];

        if ($this->enableSlugTranslations) {
            array_push($events, 'onFlush');
        }

        return $events;
    }

    /**
     * @param EventArgs $args
     */
    public function onFlush(EventArgs $args)
    {
        $ea = $this->getEventAdapter($args);

        /**
         * var $om ObjectManger
         */
        $om = $ea->getObjectManager();

        $uow = $om->getUnitOfWork();

        if ($ea->getScheduledObjectInsertions($uow)) {
            foreach ($ea->getScheduledObjectInsertions($uow) as $entity) {
                $meta = $om->getClassMetadata(get_class($entity));
                if ($config = $this->getConfiguration($om, $meta->name)) {
                    if ($entity->getSlug() == null) {
                        foreach ($config['slugs'] as $slugField) {
                            $this->slugField = $slugField['fields'][0];
                        }
                        $getter = 'get' . ucfirst($this->slugField);

                        if ($entity->{$getter}() == null) {

                            foreach ($entity->getTranslations() as $translations) {
                                $this->generateTranslatableSlug($translations, $entity, $om, $uow);
                            }

                        }
                    }
                }
            }
        }

        if ($ea->getScheduledObjectUpdates($uow)) {

            //Get Updated Fields
            foreach ($ea->getScheduledObjectUpdates($uow) as $entity) {
                if (property_exists($entity, 'object')) {
                    $object = $entity->getObject();
                    $meta = $om->getClassMetadata(get_class($entity->getObject()));
                    if ($config = $this->getConfiguration($om, $meta->name)) {

                        foreach ($config['slugs'] as $slugField) {
                            $this->slugField = $slugField['fields'][0];
                        }

                        $this->generateTranslatableSlug($entity, $object, $om, $uow);
                    }
                }
            }
        }

    }


    /**
     * Recompute Single entity Change Set
     *
     * @param ObjectManager $om
     * @param               $entity
     * @param UnitOfWork    $uow
     */
    protected function updateFiled(ObjectManager $om, $entity, UnitOfWork $uow)
    {
        $meta = $om->getClassMetadata(get_class($entity));
        $uow->recomputeSingleEntityChangeSet($meta, $entity);
    }

    /**
     * Check if slug is null, and generate slug
     *
     *
     * @param               $entity
     * @param               $object
     * @param ObjectManager $om
     * @param UnitOfWork    $uow
     */
    public function generateTranslatableSlug($entity, $object, ObjectManager $om, UnitOfWork $uow)
    {
        if ($entity->getField() == 'slug') {
            if ($entity->getContent() == null) {
                $entity->setContent(
                    $this->transliteration(
                        $this->getTitleForSlug($object->getTranslations(), $entity->getLocale(), $this->slugField)
                    )
                );

            } else {
                $entity->setContent($this->transliteration($entity->getContent()));
            }
            $this->updateFiled($om, $entity, $uow);
        }
    }

    /**
     * Get slug Title for selected locale
     *
     * @param $translations
     * @param $locale
     * @param $slugField
     *
     * @return string
     */
    public static function getTitleForSlug($translations, $locale, $slugField)
    {
        foreach ($translations as $translation) {
            if ($translation->getField() == $slugField && $translation->getLocale() == $locale) {
                return $translation->getContent();
                break;
            }
        }
    }


    /**
     * Transliteration rules, convert russian symbols to en
     *
     * @param $slugFieldContent
     *
     * @return string
     */
    public static function transliteration($slugFieldContent)
    {

        $slugFieldContent = mb_convert_encoding((string) $slugFieldContent, 'UTF-8', mb_list_encodings());

        $options = [
            'delimiter'     => '-',
            'limit'         => null,
            'lowercase'     => true,
            'replacements'  => [],
            'transliterate' => false,
        ];

        $char_map = [
            // Russian
            'А' => 'A',
            'Б' => 'B',
            'В' => 'V',
            'Г' => 'G',
            'Д' => 'D',
            'Е' => 'E',
            'Ё' => 'E',
            'Ж' => 'Zh',
            'З' => 'Z',
            'И' => 'I',
            'Й' => 'Y',
            'К' => 'K',
            'Л' => 'L',
            'М' => 'M',
            'Н' => 'N',
            'О' => 'O',
            'П' => 'P',
            'Р' => 'R',
            'С' => 'S',
            'Т' => 'T',
            'У' => 'U',
            'Ф' => 'F',
            'Х' => 'H',
            'Ц' => 'C',
            'Ч' => 'Ch',
            'Ш' => 'Sh',
            'Щ' => 'Sh',
            'Ъ' => '',
            'Ы' => 'Y',
            'Ь' => '',
            'Э' => 'E',
            'Ю' => 'Yu',
            'Я' => 'Ya',
            'а' => 'a',
            'б' => 'b',
            'в' => 'v',
            'г' => 'g',
            'д' => 'd',
            'е' => 'e',
            'ё' => 'e',
            'ж' => 'zh',
            'з' => 'z',
            'и' => 'i',
            'й' => 'y',
            'к' => 'k',
            'л' => 'l',
            'м' => 'm',
            'н' => 'n',
            'о' => 'o',
            'п' => 'p',
            'р' => 'r',
            'с' => 's',
            'т' => 't',
            'у' => 'u',
            'ф' => 'f',
            'х' => 'h',
            'ц' => 'c',
            'ч' => 'ch',
            'ш' => 'sh',
            'щ' => 'sh',
            'ъ' => '',
            'ы' => 'y',
            'ь' => '',
            'э' => 'e',
            'ю' => 'yu',
            'я' => 'ya'
        ];

        // Transliterate characters to ASCII
        $slugFieldContent = str_replace(array_keys($char_map), $char_map, $slugFieldContent);

        // Replace non-alphanumeric characters with our delimiter
        $slugFieldContent = preg_replace('/[^\p{L}\p{Nd}]+/u', $options['delimiter'], $slugFieldContent);

        // Remove delimiter from ends
        $slugFieldContent = trim($slugFieldContent, $options['delimiter']);

        return $options['lowercase'] ? mb_strtolower($slugFieldContent, 'UTF-8') : $slugFieldContent;
    }

}