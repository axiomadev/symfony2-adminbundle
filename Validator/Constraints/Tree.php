<?php

namespace Axioma\AdminBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;


/**
 * @Annotation
 */
class Tree extends Constraint
{
    public $message = 'Нельзя поставить родителя на самого себя';

    public function validatedBy()
    {
        return 'tree_validation';
    }

    public function getTargets()
    {
        return self::CLASS_CONSTRAINT;
    }
}
