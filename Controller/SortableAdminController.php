<?php
namespace Axioma\AdminBundle\Controller;

use Sonata\AdminBundle\Controller\CRUDController;

class SortableAdminController extends CRUDController
{
    public function moveAction($id, $position)
    {
        $object = $this->admin->getObject($id);

        $lastPosition = $this->getLastPosition(get_class($object));
        $position = $this->getPosition($object, $position, $lastPosition);

        $object->setPosition($position);
        $this->admin->update($object);

        if ($this->isXmlHttpRequest()) {
            return $this->renderJson(array(
                    'result' => 'ok',
                    'objectId' => $this->admin->getNormalizedIdentifier($object)
                ));
        }

        $translator = $this->get('translator');
        $this->get('session')->getFlashBag()->set('sonata_flash_info', $translator->trans('admin.position.updated'));

        return $this->redirect($this->getRequest()->headers->get('referer'));
    }

    private function getPosition($object, $position, $lastPosition)
    {
        switch ($position) {
            case 'up' :
                if ($object->getPosition() > 0) {
                    $newPosition = $object->getPosition() - 1;
                }
                break;
            case 'down':
                if ($object->getPosition() < $lastPosition) {
                    $newPosition = $object->getPosition() + 1;
                }
                break;

            case 'top':
                if ($object->getPosition() > 0) {
                    $newPosition = 0;
                }
                break;

            case 'bottom':
                if ($object->getPosition() < $lastPosition) {
                    $newPosition = $lastPosition;
                }
                break;

            default: $newPosition = 0;
        }

        return $newPosition;

    }

    private function getLastPosition($entity)
    {
        $em = $this->getDoctrine()->getManager();
        $query = $em->createQuery('SELECT MAX(m.position) FROM '.$entity.' m');
        $result = $query->getResult();

        if (array_key_exists(0, $result)) {
            return intval($result[0][1]);
        }

        return 0;
    }
}