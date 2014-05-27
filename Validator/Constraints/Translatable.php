<?php

namespace Axioma\AdminBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class Translatable extends Constraint
{
    public $notNullMessage = 'Поле "{{ transFieldName }}" для локали "{{ locale }}" обязательное';
    public $uniqSlug = '"slug" "{{ slug }}" для локали "{{ locale }}" уже существует';

    public function validatedBy()
    {
        return 'validator.unique.axioma.translatable';
    }

    public function getTargets()
    {
        return self::CLASS_CONSTRAINT;
    }
}