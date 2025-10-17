<?php

namespace App\Controllers\Security;

use App\Security\SecurityConfigurationResolver;

class LoginAuthentication extends SecurityController
{
    public function login()
    {
        if ($this->request->getMethod() == "GET"){

            $path       = $this->securityConfig->loginPath;
            $username   = $this->securityConfig->usernameField;
            $password   = $this->securityConfig->passwordField;

            return view('security/login',
                [
                    'route'=>$path,
                    'usernameField'=>$username,
                    'passwordField'=>$password
                ]);
        }


    }
}