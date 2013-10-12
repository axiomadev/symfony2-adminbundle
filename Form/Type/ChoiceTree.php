<?php

namespace Axioma\AdminBundle\Form\Type;

use Doctrine\ORM\EntityRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;
use Symfony\Component\OptionsResolver\Options;

/**
 * Category type
 */
class ChoiceTree extends AbstractType
{
    /**
     * {@inheritDoc}
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver)
    {
        $resolver->setDefaults(array(
            'hideRoot' => false,
            'query_builder' => function (Options $options) {
                return function(EntityRepository $er) use ($options) {
                    $qb = $er->createQueryBuilder('c');
                    if ($options['hideRoot'] === true) {
                        $qb->where('c.lvl != 0');
                    }
                    $qb->orderBy('c.root, c.lft', 'ASC');
                    return $qb;
                };
            },
        ));
    }

    /**
     * {@inheritDoc}
     */
    public function getParent()
    {
        return 'entity';
    }

    /**
     * {@inheritDoc}
     */
    public function getName()
    {
        return 'choice_tree';
    }
}
