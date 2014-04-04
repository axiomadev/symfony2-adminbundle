<?php

namespace Axioma\AdminBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class AdminBundle extends Bundle
{
    public function getParent(){
        return "SonataAdminBundle";
    }
}
