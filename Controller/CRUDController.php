<?php

/*
 * This file is part of the Sonata package.
 *
 * (c) Thomas Rabaix <thomas.rabaix@sonata-project.org>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Axioma\AdminBundle\Controller;

use Sonata\AdminBundle\Controller\CRUDController as BaseController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

class CRUDController extends BaseController
{
    /**
     * return the Response object associated to the list action
     *
     * @return Response
     * @throws \Symfony\Component\Security\Core\Exception\AccessDeniedException
     */
    public function listAction()
    {
        if (false === $this->admin->isGranted('LIST')) {
            throw new AccessDeniedException();
        }

        $datagrid = $this->admin->getDatagrid();
        $formView = $datagrid->getForm()->createView();

        // set the theme for the current Admin Form
        $this->get('twig')->getExtension('form')->renderer->setTheme($formView, $this->admin->getFilterTheme());

        // todo: better implementation ?
        // -------------------------
        $maxPosition = 0;
        if(property_exists($this->admin->getModelManager()->getModelInstance($this->admin->getClass()), 'position'))
        {
            $query = $this->admin->getModelManager()->createQuery($this->admin->getClass(), 'o');
            $maxPosition = $query->select('MAX(o.position)')->getQuery()->getSingleScalarResult();
        }
        // -------------------------

        return $this->render($this->admin->getTemplate('list'), array(
                'action'   => 'list',
                'form'     => $formView,
                'datagrid' => $datagrid,
                'max_position' => array('max_position' => $maxPosition),
                'csrf_token' => $this->getCsrfToken('sonata.batch'),
            ));
    }
}
