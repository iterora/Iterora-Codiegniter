<?php

namespace App\Security\Authenticator;

use CodeIgniter\HTTP\IncomingRequest;

interface AuthenticatorInterface
{
    public function authenticate(IncomingRequest $request);
}