<?php

namespace Axioma\AdminBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class SortingController
 * @package AudarInfo\PlatformBundle\Controller
 */
class SortingController extends Controller
{

    /**
     * @param $module
     * @return JsonResponse
     */
    public function  postAction($module)
    {
        $user = $this->getUser();
        $postData = json_decode($this->getRequest()->getContent());

        if (isset($postData->hidden)) {
            $data = $user->getAdminSort();
            $data[$module] = $postData;
            $user->setAdminSort($data);
            $em = $this->getDoctrine()->getManager();
            $em->persist($user);
            $em->flush();

            $response = $data[$module];

        } else {

            $userData = $user->getAdminSort();

            if (isset($userData[$module]->hidden)) {
                $response = $userData[$module];
            } else {

                $response = array(
                    "hidden" => array(),
                    "sortIndex" => null
                );
            }
        }

        $return = new JsonResponse($response);

        //prevent caching
        $return->setMaxAge(0);
        $return->headers->addCacheControlDirective('must-revalidate', true);


        return $return;
    }


    /**
     * @param $module
     * @return JsonResponse
     */
    public function  getAction($module)
    {
        $user = $this->getUser();
        $data = $user->getAdminSort();
        if (isset($data[$module])) {
            $response = $data[$module];
        } else {
            $response = array(
                "hidden" => array(),
                "sortIndex" => null
            );
        }
        $return = new JsonResponse($response);

        //prevent caching
        $return->setMaxAge(0);
        $return->headers->addCacheControlDirective('must-revalidate', true);

        return $return;
    }
}
