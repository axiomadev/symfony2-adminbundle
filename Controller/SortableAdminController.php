<?php
namespace Axioma\AdminBundle\Controller;

use Sonata\AdminBundle\Controller\CRUDController;

/**
 * Class SortableAdminController
 *
 * @package Axioma\AdminBundle\Controller
 */
class SortableAdminController extends CRUDController
{
    /**
     * @param string $id
     * @param string $position
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse|\Symfony\Component\HttpFoundation\Response
     */
    public function moveAction($id, $position)
    {
        $object = $this->admin->getObject($id);

        $lastPosition = $this->getLastPosition(get_class($object));
        $position = $this->getPosition($object, $position, $lastPosition);

        $object->setPosition($position);
        $this->admin->update($object);

        if ($this->isXmlHttpRequest()) {
            return $this->renderJson(
                [
                    'result'   => 'ok',
                    'objectId' => $this->admin->getNormalizedIdentifier($object)
                ]
            );
        }

        $translator = $this->get('translator');
        $this->get('session')->getFlashBag()->set('sonata_flash_info', $translator->trans('admin.position.updated'));

        return $this->redirect($this->getRequest()->headers->get('referer'));
    }

    /**
     * @param object $object
     * @param string $position
     * @param string $lastPosition
     *
     * @return int
     */
    private function getPosition($object, $position, $lastPosition)
    {
        $newPosition = $object->getPosition();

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
        }

        return $newPosition;
    }

    /**
     * @param string $entity
     *
     * @return int
     */
    private function getLastPosition($entity)
    {
        // @todo: quick dirty hack
        if (stripos($entity, 'Document\\') !== false) {

            $dm = $this->get('doctrine_mongodb')->getManager();

            return (int) $dm->getRepository($entity)
                ->createQueryBuilder()
                ->hydrate(false)
                ->select('position')
                ->sort('position', 'desc')
                ->limit(1)
                ->getQuery()
                ->getSingleResult()['position'];

        } else {

            $em = $this->getDoctrine()->getManager();

            return (int) $em->createQuery('SELECT MAX(m.id) FROM ' . $entity . ' m')
                ->getSingleScalarResult();
        }
    }
}