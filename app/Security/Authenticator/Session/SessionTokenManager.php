<?php

namespace App\Security\Authenticator\Session;

use App\ApplicationConfiguration\MonologConfiguration;
use App\ApplicationConfiguration\SecurityConfig;
use App\Security\SecurityConfigurationResolver;
use Monolog\Logger;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Exception\TokenNotFoundException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class SessionTokenManager implements SessionTokenManagerInterface
{
    private TokenStorageInterface $tokenStorage;
    private SecurityConfig $securityConfig;
    private SecurityConfigurationResolver $configurationResolver;
    private UserProviderInterface $userProvider;
    private Logger $logger;

    public function __construct()
    {
        $this->logger                = MonologConfiguration::getSecurityLogger();
        $this->configurationResolver = SecurityConfigurationResolver::getInstance();
        $this->securityConfig = $this->configurationResolver->getSecurityConfig();
        $this->tokenStorage   = $this->configurationResolver->getTokenStorage();
        $this->userProvider   = $this->configurationResolver->getUserProvider();
    }

    public function generate(UserInterface $user)
    {
        $sessionName = $this->securityConfig->cookieName;

        // firewall kita tidak gunakan,
        // karena kita basisnya filter
        $token = new UsernamePasswordToken($user,'x',$user->getRoles());

        $dataSession = [
            'identifier'=>$token->getUserIdentifier(),
            'roles'=>$token->getRoleNames()
        ];

        // session tidak bisa save object
        session()->set($sessionName,$dataSession);

        $this->logger->debug("Success generating session");

        $this->tokenStorage->setToken($token);
    }

    public function refresh()
    {
        $sessionName = $this->securityConfig->cookieName;

        $result = session()->get($sessionName);

        if ($result == null){
            $this->logger->debug("session has expired");

            throw new TokenNotFoundException("sesi telah habis");
        }

        $this->logger->debug("Success refresh token");

        // todo perbaiki tokenInterface ini double 2x di generate
        $user = $this->userProvider->loadUserByIdentifier($result['identifier']);

        $token = new UsernamePasswordToken($user,'x',$user->getRoles());

        $this->tokenStorage->setToken($token);
    }
}