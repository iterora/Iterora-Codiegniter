<?php

namespace App\Security\UserProvider;

use App\ApplicationConfiguration\MonologConfiguration;
use App\Security\SecurityConfigurationResolver;
use Monolog\Logger;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

/**
 * Semacam Repository
*/
class StaticUserProvider implements UserProviderInterface
{
    private array $users;
    private Logger $logger;


    public function __construct()
    {
        $passwordEncoder = SecurityConfigurationResolver::getInstance()->getPasswordHasher();

        $this->logger    = MonologConfiguration::getSecurityLogger();
        $this->users = [
            1 => ['email' => 'admin@gmail.com', 'user_id'=>1,'status'=>true,
                'password' => $passwordEncoder->hash("admin12345"),
                'role' => ['ROLE_ADMIN']],
            2 => ['email' => 'user@gmail.com', 'user_id'=>2,'status'=>true,
                'password' => $passwordEncoder->hash("user12345"),
                'role' => ['ROLE_USER']],
        ];
    }
    public function refreshUser(UserInterface $user): UserInterface
    {
        // TODO: Implement refreshUser() method.
    }

    public function supportsClass(string $class): bool
    {
        // TODO: Implement supportsClass() method.
    }

    /**
     * @param string $identifier
     * @return UserInterface
     * @throws UserNotFoundException
     */
    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $this->logger->debug("start find user {$identifier} with static user provider");

        foreach ($this->users as $data){
            if ($data['email'] === $identifier){

                $factory = SecurityConfigurationResolver::getInstance()->getUserFactory();

                $user    = $factory->createFromArray($data);

                return $user;
            }
        }

        throw new UserNotFoundException("user {$identifier} not found");
    }
}