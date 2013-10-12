<?php
namespace Axioma\AdminBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Sensio\Bundle\FrameworkExtraBundle\Configuration\Template;
use Symfony\Component\HttpFoundation\JsonResponse;
use JMS\SecurityExtraBundle\Annotation\Secure;
use AudarInfo\Entity\User;

class AdminController extends Controller
{
    /**
     * @Secure(roles="ROLE_SUPER_ADMIN")
     */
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

    /**
     * @Secure(roles="ROLE_SUPER_ADMIN")
     */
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

    /**
     * @Secure(roles="ROLE_SUPER_ADMIN")
     */
    public function getUserAction($fieldName, $fieldValue)
    {
        $userRepository = $this->getDoctrine()->getRepository('AudarInfo:User');

        $fieldName = ucfirst($fieldName);
        $method = 'findOneBy'.$fieldName;

        /**
         * @var $user User
         */
        $user = $userRepository->{$method}($fieldValue);

        if ($user) {
            $response = array(
                'id' => $user->getId(),
                'email' => $user->getEmail(),
                'inn' => $user->getInn(),
                'kpp' => $user->getKpp(),
                'login' => $user->getUsername(),
                'company_title' => $user->getCompanyTitle(),
                'manager' => $user->getManager(),
                'user_from' => $user->getUserFrom(),
            );
        }
        else {
            $response = array();
        }

        return new JsonResponse($response);
    }
}