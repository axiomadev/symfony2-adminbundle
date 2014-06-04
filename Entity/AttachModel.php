<?php

namespace Axioma\AdminBundle\Entity;

use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Constraints\File;

/**
 * Abstract class for control attachments model (Image, flash, other files)
 *
 * For upload files in your entity please usage ORM\HasLifecycleCallbacks (preUpdate, prePersist)
 *
 * Usage:
 *      1) Enable namespaces
 *
 *       use Axioma\AdminBundle\Entity\AttachModel;
 *       use Symfony\Component\HttpFoundation\File\UploadedFile;
 *       use Axioma\AdminBundle\Validator\Constraints as Validator;
 *
 *      2) Extend ur class:
 *
 *          class MyClass extends AttachModel
 *
 *      3) Add methods
 *          - getUploadPath
 *          - uploadMyFile
 *          - preRemove
 *      (Example u can get in http://lab.axioma.lv/axioma/audarinfo/blob/dev/src/AudarInfo/Entity/Banner.php)
 *
 *      3.1) OPTIONAL. Add validation:
 *
 *      Validator\AttachFile(
 *          mimeTypes = {"image/png", "image/gif", ...},
 *          targetName = "banner", (name of your image field)
 *          required = true  (optional)
 *          maxSize = 2000000 (bytes)
 *      )
 *
 *      4) In admin class ur field should looks like:
 *          ->add(
 *              'file',
 *              'image',
 *                  array(
 *                      'label' => 'Баннер',
 *                      'required' => true,
 *                      'path' => $this->getSubject()->getBanner()
 *                  )
 *          )
 */
abstract class AttachModel
{
    protected $file;

    /**
     * Sets file.
     *
     * @param UploadedFile $file
     */
    public function setFile($file)
    {
        $this->file = $file;
    }

    /**
     * Get file.
     *
     * @return UploadedFile
     */
    public function getFile()
    {
        return $this->file;
    }

    /**
     * Get upload path
     *
     * @return string
     */
    abstract protected function getUploadPath();

    /**
     * Get web upload path
     *
     * @param null|string $uploadPath
     *
     * @return string
     */
    public function getFullUploadPath($uploadPath = null)
    {
        return '/uploads' . ($uploadPath === null ? $this->getUploadPath() : $uploadPath);
    }

    /**
     * Get root web path
     *
     * @return string
     */
    protected function getRootWebPath()
    {
        return realpath(__DIR__ . '/../../../../../../web');
    }

    /**
     * Upload file
     *
     * @param string|UploadedFile $file
     * @param string              $uploadPath
     * @param string              $fileName
     *
     * @return bool|string
     */
    protected function uploadFile($file, $uploadPath = null, $fileName = null)
    {
        if (!$file instanceof UploadedFile) {
            return false;
        }

        if (null === $fileName) {
            if (null === $ext = $file->guessExtension()) {
                $ext = $file->getExtension();
            }


            $fileName = sha1(uniqid(mt_rand(), true));

            if (null !== $ext) {
                $fileName .= '.' . $ext;
            }
        }

        $fullUploadPath = $this->getFullUploadPath($uploadPath);
        $rootPath = $this->getRootWebPath();

        $movePath = $rootPath . $fullUploadPath;

        $file->move($movePath, $fileName);

        return $fullUploadPath . '/' . $fileName;
    }

    /**
     * Remove file
     *
     * @param string $file
     *
     * @return null|bool
     */
    public function removeFile($file)
    {
        if (!$file) {
            return null;
        }

        if (!is_file($file)) {
            if (is_file($this->getRootWebPath() . $file)) {
                $file = $this->getRootWebPath() . $file;
            }
        }

        if (is_file($file)) {
            return @unlink($file);
        }

        return null;
    }
}
