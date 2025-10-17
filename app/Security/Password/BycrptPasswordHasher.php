<?php

namespace App\Security\Password;

use Symfony\Component\PasswordHasher\Hasher\PasswordHasherFactory;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

class BycrptPasswordHasher implements PasswordHasherInterface
{
    private PasswordHasherInterface $passwordHasher;

    public function __construct()
    {
        // cost itu iterasi dari algoritma bycrypt dalam membuat hashnya
        // ex : valuenya 2 maka 2^2 = 4 iterasi
        // ini digunakan agar semakin sulit untuk dibobol
        // tetapi semakin besar maka semakin lambat proses pembuatannya
        $factory = new PasswordHasherFactory([
        'main' => ['algorithm' => 'bcrypt','cost'=>4]]);

        $this->passwordHasher = $factory->getPasswordHasher('main');
    }

    public function hash(#[\SensitiveParameter] string $plainPassword): string
    {
        if (strlen($plainPassword)<=8){
            throw new \InvalidArgumentException("Password to weak");
        }
        if (strlen($plainPassword)>60){
            throw new \InvalidArgumentException("Password to long");
        }

        return $this->passwordHasher->hash($plainPassword);
    }

    public function verify(string $hashedPassword, #[\SensitiveParameter] string $plainPassword): bool
    {
       return $this->passwordHasher->verify($hashedPassword,$plainPassword);
    }

    public function needsRehash(string $hashedPassword): bool
    {
        // TODO: Implement needsRehash() method.
    }
}