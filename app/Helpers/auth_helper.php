<?php

use App\Security\SecurityConfigurationResolver;

if (! function_exists('currentUser')) {

    function currentUser()
    {
        $resolver = SecurityConfigurationResolver::getInstance();
        $userImpl = $resolver->getUserImpl();

        $user =  $resolver->getTokenStorage()->getToken()->getUser();

        if ($user instanceof  $userImpl){
            return $user;
        }
    }
}