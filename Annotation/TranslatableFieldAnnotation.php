<?php
namespace Axioma\AdminBundle\Annotation;

use Doctrine\Common\Annotations\Annotation;

/**
 * @Annotation
 */
class TranslatableFieldAnnotation extends Annotation
{
    public $notNull;
    public $uniqSlug;
}