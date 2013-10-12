<?php

namespace Axioma\AdminBundle\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;

/**
 * Class SortingControllerTest
 * @package AudarInfo\PlatformBundle\Tests\Controller
 */
class SortingControllerTest extends WebTestCase
{
    /**
     * Test getAction Method
     */
    public function testGet()
    {
        $client = $this->createClient(array('environment' => 'test'));
        $crawler = $this->requestWithAuth($client, 'GET', '/admin/settings/sort/get/page');
        $this->assertEquals($client->getResponse()->getStatusCode(), 200);


    }

    /**
     *  Test postAction Method
     */
    public function testPost()
    {


        $client = $this->createClient(array('environment' => 'test'));
        $crawler = $this->requestWithAuth($client, 'POST', '/admin/settings/sort/page');
        $this->assertEquals($client->getResponse()->getStatusCode(), 200);

    }

    /**
     * @param $client
     * @param $method
     * @param $uri
     * @param array $parameters
     */
    protected function requestWithAuth($client, $method, $uri, $parameters = array())
    {
        $server = array('PHP_AUTH_USER' => 'admin', 'PHP_AUTH_PW' => 'admin');

        $client->request($method, $uri, $parameters, array(), $server);
    }

}
