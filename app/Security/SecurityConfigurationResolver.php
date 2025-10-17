<?php

namespace App\Security;

use App\ApplicationConfiguration\SecurityConfig;
use CodeIgniter\Model;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorage;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManager;
use Symfony\Component\Security\Core\Authorization\Voter\RoleVoter;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class SecurityConfigurationResolver
{
    private static ?SecurityConfigurationResolver $configurationResolver=null;
    private ?SecurityConfig $securityConfig=null;
    private ?UserProviderInterface $userProvider = null;
    private ?Model $userModel                    = null;
    private ?UserFactoryInterface $userFactory = null;
    private ?TokenStorageInterface $tokenStorage;
    private ?PasswordHasherInterface $passwordHasher=null;
    private $userImplementataion=null;// biarkan tanpa tipe data, karena ini implementator UserInterface
    // todo kedepannya bisa tambah voter seperti permission (EDIT_POST)
    private ?RoleVoter $roleVoter=null;

    private function __construct()
    {
        $this->securityConfig = new SecurityConfig();
        $this->tokenStorage   = new TokenStorage();
    }
    // NOTE :  JANGAN PAKAI METHOD is_class_exist()
    // KALIAN AKAN KENA TIMEOUT 30 SEC
    // KARENA LOOPING SYSTEM AUTOLOAD
    public function getUserImpl()
    {
        if ($this->userImplementataion === null) {
            $class = $this->securityConfig->userEntity;
            $this->userImplementataion = new $class();
        }
        return $this->userImplementataion;
    }

    public function getUserModel()
    {
        if ($this->userModel == null){
            $class = $this->securityConfig->userModelClass;
            $this->userModel = new $class;
        }
        return $this->userModel;
    }

    public function getRoleVoter(): RoleVoter
    {
        if ($this->roleVoter == null){
            $prefix = $this->securityConfig->prefixAuthorization;
            $this->roleVoter = new RoleVoter($prefix);
        }
        return $this->roleVoter;
    }

    public function getPasswordHasher()
    {
        if ($this->passwordHasher === null) {
            $class = $this->securityConfig->passwordHasherProvider;
            $this->passwordHasher = new $class();
        }
        return $this->passwordHasher;
    }

    public function getUserProvider(): UserProviderInterface
    {
        if ($this->userProvider === null) {
            $class = $this->securityConfig->userProvider;
            $this->userProvider = new $class();
        }
        return $this->userProvider;
    }

    public function getUserFactory(): UserFactoryInterface
    {
        if ($this->userFactory === null) {
            $class = $this->securityConfig->userFactories;
            $this->userFactory = new $class();
        }
        return $this->userFactory;
    }

    public function getTokenStorage(): TokenStorageInterface
    {
        return $this->tokenStorage;
    }

    public static function getInstance()
    {
        if (self::$configurationResolver == null){
            self::$configurationResolver = new SecurityConfigurationResolver();
        }
        return self::$configurationResolver;
    }

    public function getSecurityConfig(): SecurityConfig
    {
        return $this->securityConfig;
    }


}