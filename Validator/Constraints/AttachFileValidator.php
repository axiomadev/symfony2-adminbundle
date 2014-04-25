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
    /**
     * @param mixed $object
     * @param Constraint $constraint
     * @return bool
     */
    public function validate($object, Constraint $constraint)
    {
        $allowedMimeTypes = $constraint->getMimeTypes();

        if ($object->getFile() instanceof UploadedFile) {

            $maxSize = $this->convertToBytes($constraint->getMaxSize());
            if ($object->getFile()->getClientSize() > 0) {

                $size = $maxSize ? $maxSize : $object->getFile()->getMaxFilesize();
                if ($object->getFile()->getClientSize() > $size) {

                    $message = 'Недопустимый размер файла! Размер не должен превышать ' .
                        $this->convertFromBytes($size);
                    $this->context->addViolationAt('file', $message);

                    return false;
                }
            }

            $mimeType = $object->getFile()->getMimeType();
            if (!in_array($mimeType, $allowedMimeTypes)) {
                $this->context->addViolationAt(
                    'file',
                    "Недопустимый формат файла $mimeType! Ожидаемый формат " . implode(', ', $allowedMimeTypes)
                );

                return false;
            }
        }

        $uploader = 'upload' . ucfirst($constraint->getTargetName());
        $object->$uploader();

        if ($constraint->getRequired()) {
            $targetGetter = 'get' . ucfirst($constraint->getTargetName());

            if (!$object->getFile() instanceof UploadedFile && !$object->$targetGetter(
                    ) instanceof UploadedFile && !$object->$targetGetter()
            ) {
                $this->context->addViolationAt('file', 'Поле не должно быть пустым!');
            }
        }
    }

    /**
     * Convert from bytes (f.e: 1024 => 1M)
     *
     * @param $size
     * @param int $precision
     * @return string
     */
    protected function convertFromBytes($size, $precision = 1)
    {
        $base = log($size) / log(1024);
        $suffixes = array('', 'k', 'M', 'G', 'T');

        return round(pow(1024, $base - floor($base)), $precision) . $suffixes[floor($base)];
    }

    /**
     * Convert to bytes (f.e: 1M => 1024)
     *
     * @param $input
     * @return mixed
     */
    protected function convertToBytes($input)
    {
        preg_match('/(\d+)(\w+)/', $input, $matches);
        $type = strtolower($matches[2]);
        switch ($type) {
            case "b":
                $output = $matches[1];
                break;
            case "k":
                $output = $matches[1] * 1024;
                break;
            case "m":
                $output = $matches[1] * 1024 * 1024;
                break;
            case "g":
                $output = $matches[1] * 1024 * 1024 * 1024;
                break;
            case "t":
                $output = $matches[1] * 1024 * 1024 * 1024;
                break;
            default:
                $output = $input;
        }

        return $output;
    }
}