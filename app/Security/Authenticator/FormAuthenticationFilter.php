<?php

namespace App\Security\Authenticator;

use App\ApplicationConfiguration\MonologConfiguration;
use App\ApplicationConfiguration\SecurityConfig;
use App\Security\Authenticator\Session\SessionTokenManager;
use App\Security\Authenticator\Session\SessionTokenManagerInterface;
use App\Security\SecurityConfigurationResolver;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use Monolog\Logger;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

class FormAuthenticationFilter implements FilterInterface
{
    // by default menggunakan session
    private SessionTokenManagerInterface $sessionAuthentication;
    private Logger $logger;
    private SecurityConfigurationResolver $configurationResolver;
    private SecurityConfig $securityConfig;
    private UserInterface $user;
    private PasswordHasherInterface $passwordHasher;
    private UserProviderInterface $userProvider;
    private ?array $validationRules =null;
    private string $loginPath;

    public function __construct()
    {
        $this->sessionAuthentication = new SessionTokenManager();
        $this->logger                = MonologConfiguration::getSecurityLogger();
        $this->configurationResolver = SecurityConfigurationResolver::getInstance();
        $this->securityConfig        = $this->configurationResolver->getSecurityConfig();
        $this->passwordHasher        = $this->configurationResolver->getPasswordHasher();
        $this->userProvider          = $this->configurationResolver->getUserProvider();

        $this->validationRules       = $this->securityConfig->validationRules;
        $this->loginPath             = $this->securityConfig->loginPath;
    }


    public function before(RequestInterface $request, $arguments = null)
    {
        if ($request instanceof IncomingRequest){

            // mendapatkan name input, berdasarkan konfigurasi user
            $usernameField = $this->securityConfig->usernameField;
            $passwordField = $this->securityConfig->passwordField;

            // mendapatkan data request
            $username = $request->getPost($usernameField);
            $password = $request->getPost($passwordField);

            // validation
            helper('form');
            helper('validation');

            $validator = Services::validation();

            if ($this->validationRules!=null){
                $validator->setRules($this->validationRules);

                $statusValidation = $validator->run([
                                        $usernameField=>$username,
                                        $passwordField=>$password
                                    ]);

                if ($statusValidation == false){
                    return redirect()
                        ->to($this->loginPath)
                        ->withInput();
                }

            }



            try {
                // mendapatkan data dari database/provider
                $this->user = $this->userProvider->loadUserByIdentifier($username);


                $this->logger->debug("user has found {$username}");


                if ($this->user instanceof PasswordAuthenticatedUserInterface){

                    // verif password
                    $result = $this->passwordHasher->verify($this->user->getPassword(),$password);

                    // apabila password salah
                    if ($result==false){
                        $this->logger->debug("user password are incorrect");

                        return redirect()->back()->with("message","Username or password are incorrect");
                    }


                    $this->logger->info("user successfully login {$this->user->getUserIdentifier()}");
                    $this->sessionAuthentication->generate($this->user);
                }

            }catch (UserNotFoundException $exception){
                return redirect()->back()->with("message", $exception->getMessage());
            }

        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {


    }
}