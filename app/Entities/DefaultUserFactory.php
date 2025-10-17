<?php

namespace App\Entities;

use App\Security\UserFactoryInterface;
use Symfony\Component\Security\Core\User\UserInterface;

class DefaultUserFactory implements UserFactoryInterface
{

    public function createFromArray(array $data): UserInterface
    {
        $user =  new User();
        $user->setId($data['user_id']);
        $user->setStatus($data['status']);
        $user->setEmail($data['email']);
        $user->setPassword($data['password']);
        $user->setRoles($data['role']);

        return $user;
    }
}