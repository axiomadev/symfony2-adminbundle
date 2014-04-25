<?php

namespace Axioma\AdminBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class AttachFile extends Constraint
{
    public $requiredMessage = 'Поле не должно быть пустым';
    protected $required;
    protected $targetName;
    protected $mimeTypes;
    protected $maxSize;

    /**
     * @param $options
     * @throws InvalidOptionsException
     */
    public function construct($options)
    {
        if (!is_array($options['mimeTypes'])) {
            throw new InvalidOptionsException('mimeTypes must be an array');
        } else {
            $this->mimeTypes = $options['mimeTypes'];
        }

        if ($options['targetName'] && !is_string($options['targetName'])) {
            throw new InvalidOptionsException('targetName must be an string');
        } else {
            $this->targetName = $options['targetName'];
        }

        if ($options['required'] && !is_bool($options['required'])) {
            throw new InvalidOptionsException('required must be an boolean');
        } else {
            $this->required = $options['required'];
        }

        if ($options['maxSize']) {
            $this->maxSize = $options['maxSize'];
        }
    }

    /**
     * @return array
     */
    public function getMimeTypes()
    {
        return $this->mimeTypes;
    }

    /**
     * @return boolean
     */
    public function getRequired()
    {
        return $this->required;
    }

    /**
     * @return boolean
     */
    public function getTargetName()
    {
        return $this->targetName;
    }

    /**
     * @return string
     */
    public function validatedBy()
    {
        return 'attach_file_validation';
    }

    /**
     * @return array|string
     */
    public function getTargets()
    {
        return self::CLASS_CONSTRAINT;
    }

    /**
     * @return string
     */
    public function getMaxSize()
    {
        return $this->maxSize;
    }
}
