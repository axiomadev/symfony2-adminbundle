<?php

namespace Axioma\AdminBundle\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilder;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolverInterface;

class GoogleMapType extends AbstractType
{
    /**
     * {@inheritdoc}
     */
    public function setDefaultOptions(OptionsResolverInterface $resolver)
    {
        $resolver->setDefaults(
            array(
                'width' => 300,
                // the width of the map
                'height' => 300,
                // the height of the map
                'default_lat' => 51.5,
                // the starting position on the map
                'default_lng' => -0.1245,
            )
        );
    }

    /**
     * {@inheritdoc}
     */
    public function buildView(FormView $view, FormInterface $form, array $options)
    {
        $vars = array(
            'width' => $options['width'],
            'height' => $options['height'],
            'default_lat' => $options['default_lat'],
            'default_lng' => $options['default_lng'],
        );

        $view->vars = array_merge($view->vars, $vars);
    }

    public function getParent()
    {
        return 'form';
    }

    public function getName()
    {
        return 'google_maps';
    }
}