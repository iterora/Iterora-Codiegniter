<?php

namespace App\Security\UserProvider;

use App\ApplicationConfiguration\MonologConfiguration;
use App\Security\SecurityConfigurationResolver;
use CodeIgniter\Model;
use Monolog\Logger;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class DatabaseUserProvider implements UserProviderInterface
{
    private Model $userModel;
    private Logger $logger;
    private string $usernameField;

    public function __construct()
    {
        $resolver = SecurityConfigurationResolver::getInstance();
        $this->logger = MonologConfiguration::getSecurityLogger();
        $this->userModel     = $resolver->getUserModel();
        $this->usernameField = $resolver->getSecurityConfig()->usernameField;
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        // TODO: Implement refreshUser() method.
    }

    public function supportsClass(string $class): bool
    {
        // TODO: Implement supportsClass() method.
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $this->logger->debug("start find user {$identifier} with database user provider");

        $user = $this->userModel->where($this->usernameField,$identifier)->first();

        if ($user == null){
            throw new UserNotFoundException("user {$identifier} not found");
        }

        $factory = SecurityConfigurationResolver::getInstance()->getUserFactory();

        $user    = $factory->createFromArray($user);

        return $user;
    }
}