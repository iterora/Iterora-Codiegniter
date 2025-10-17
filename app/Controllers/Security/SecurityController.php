<?php

namespace App\Controllers\Security;

use App\ApplicationConfiguration\MonologConfiguration;
use App\ApplicationConfiguration\SecurityConfig;
use App\Controllers\BaseController;
use App\Security\SecurityConfigurationResolver;
use Monolog\Logger;

class SecurityController extends BaseController
{
    // auth untuk load function global currentUser()
    protected $helpers =['form','auth'];

    protected Logger $log;
    protected SecurityConfigurationResolver $configurationResolver;
    protected SecurityConfig $securityConfig;

    public function __construct()
    {
        $this->configurationResolver = SecurityConfigurationResolver::getInstance();
        $this->securityConfig        =$this->configurationResolver->getSecurityConfig();
        $this->log = MonologConfiguration::getApplicationLogger();
    }
}