<?php

namespace Axioma\AdminBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * @Annotation
 */
class TreeValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint)
    {
        if ($value->getParent() && $value->getId() === $value->getParent()->getId()) {
            $this->context->addViolationAt('form', $constraint->message, array(), null);
        }
    }
}
