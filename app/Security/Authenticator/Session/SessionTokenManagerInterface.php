<?php

namespace App\Security\Authenticator\Session;

use Symfony\Component\Security\Core\User\UserInterface;

interface SessionTokenManagerInterface
{
    public function generate(UserInterface $user);
    public function refresh();
}