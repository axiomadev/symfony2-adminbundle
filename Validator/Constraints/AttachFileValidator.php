<?php

namespace Axioma\AdminBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * @Annotation
 */
class AttachFileValidator extends ConstraintValidator
{
    public function validate($object, Constraint $constraint)
    {
        $allowedMimeTypes = $constraint->getMimeTypes();

        if ($object->getFile() instanceof UploadedFile) {
            $maxSize = $constraint->getMaxSize();
            if ($object->getFile()->getClientSize() == 0) {
                $size = $maxSize ? $maxSize : $object->getFile()->getMaxFilesize();
                $size = round(($size/1000000),1);
                $message = 'Недопустимый размер файла! Размер не должен превышать '.$size.' Мб' ;
                $this->context->addViolationAt(
                    'file',
                    $message
                );

                return false;
            }

            $mimeType = $object->getFile()->getMimeType();
            if (!in_array($mimeType, $allowedMimeTypes)) {
                $this->context->addViolationAt(
                    'file',
                    "Недопустимый формат файла $mimeType! Ожидаемый формат ".implode(', ', $allowedMimeTypes)
                );

                return false;
            }
        }

        $uploader = 'upload' . ucfirst($constraint->getTargetName());
        $object->$uploader();

        if ($constraint->getRequired()) {
            $targetGetter = 'get' . ucfirst($constraint->getTargetName());

            if (!$object->getFile() instanceof UploadedFile && !$object->$targetGetter() instanceof UploadedFile && !$object->$targetGetter()) {
                $this->context->addViolationAt('file', 'Поле не должно быть пустым!');
            }
        }
    }
}
