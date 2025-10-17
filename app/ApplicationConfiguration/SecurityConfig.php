<?php

namespace App\ApplicationConfiguration;

use App\Entities\DefaultUserFactory;
use App\Entities\User;
use App\Security\Password\BycrptPasswordHasher;
use App\Security\UserProvider\DatabaseUserProvider;
use App\Security\UserProvider\StaticUserProvider;
use CodeIgniter\Model;

class SecurityConfig
{
    public string $cookieName        = "I-APPLICATION";
    public string $usernameField     = "email";
    public string $passwordField     = "password";
    public string $userEntity        = User::class;// class implementator UserInterface
    public string $userProvider      = StaticUserProvider::class;// class load data user (LDAP, Database etc)
    public string $databaseProvider  = DatabaseUserProvider::class;
    public string $userModelClass    = Model::class;// sesuaikan dengan model user kalian
    // class parse data dari user provider
    // digunakan karena base codiegniter model returnnya array
    public string $userFactories          = DefaultUserFactory::class;
    public string $passwordHasherProvider = BycrptPasswordHasher::class;
    // prefix authorization nama dari role yang kamu miliki
    // apabila hanya ADMIN, USER maka isikan ""
    public string $prefixAuthorization = "ROLE_";
    public string $loginPath = "login";
    // pastikan sama dengan usernameField dan passwordField
    public array $validationRules =[
        "email"=>["required","valid_email"],
        "password"=>["required","min_length[5]"]
    ];
}