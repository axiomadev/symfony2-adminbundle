<?php

namespace Axioma\AdminBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class AxiomaAdminBundle extends Bundle
{
    public function getParent()
    {
        return "SonataAdminBundle";
    }
}
