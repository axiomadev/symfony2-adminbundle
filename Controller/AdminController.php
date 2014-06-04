<?php
namespace Axioma\AdminBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;

class AdminController extends Controller
{
    public function upAction($type, $id)
    {
        $em = $this->getDoctrine()->getManager();
        $repo = $em->getRepository(urldecode($type));
        $entity = $repo->findOneById($id);
        $position = $entity->getPosition();
        if($position > 0)
        {
            $entity->setPosition($position-1);

            $em = $this->getDoctrine()->getManager();
            $em->flush();
        }

        return $this->redirect($this->getRequest()->headers->get('referer'));
    }

    public function downAction($type, $id)
    {
        $em = $this->getDoctrine()->getManager();
        $repo = $em->getRepository(urldecode($type));
        $entity = $repo->findOneById($id);
        $position = $entity->getPosition();
        if($position < $repo->createQueryBuilder('p')->select('MAX(p.position)')->getQuery()->getSingleScalarResult())
        {
            $entity->setPosition($position+1);

            $em = $this->getDoctrine()->getManager();
            $em->flush();
        }

        return $this->redirect($this->getRequest()->headers->get('referer'));
    }
}