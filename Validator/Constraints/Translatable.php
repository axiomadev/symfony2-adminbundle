<?php

namespace Axioma\AdminBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class Translatable extends Constraint
{
    public $notNullMessage = 'Field "%transFieldName%" for "%locale%" locale should not be blank.';
    public $uniqSlug = 'Slug "%slug%" for "%locale%" locale already exists.';

    public function validatedBy()
    {
        return 'validator.unique.axioma.translatable';
    }

    public function getTargets()
    {
        return self::CLASS_CONSTRAINT;
    }
}