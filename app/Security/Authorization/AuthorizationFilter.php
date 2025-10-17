<?php

namespace App\Security\Authorization;

use App\ApplicationConfiguration\MonologConfiguration;
use App\Security\Authenticator\Session\SessionTokenManager;
use App\Security\SecurityConfigurationResolver;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use Monolog\Logger;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManager;
use Symfony\Component\Security\Core\Authorization\AuthorizationChecker;
use Symfony\Component\Security\Core\Authorization\Strategy\AffirmativeStrategy;
use Symfony\Component\Security\Core\Exception\TokenNotFoundException;

class AuthorizationFilter implements FilterInterface
{
    private Logger $logger;
    private SecurityConfigurationResolver $configurationResolver;
    private AccessDecisionManager $decisionManager;
    //todo apabila bukan session semisalnya jwt ganti ini
    private SessionTokenManager $sessionTokenManager;
    private string $loginPath;

    public function __construct()
    {
        $this->logger                  = MonologConfiguration::getSecurityLogger();
        $this->configurationResolver   = SecurityConfigurationResolver::getInstance();
        $this->sessionTokenManager     = new SessionTokenManager();

        // init decisionManager hakim rules
        $voter                 = $this->configurationResolver->getRoleVoter();
        $this->decisionManager = new AccessDecisionManager([$voter],new AffirmativeStrategy());

        $this->loginPath       = $this->configurationResolver->getSecurityConfig()->loginPath;
    }

    public function before(RequestInterface $request, $arguments = null)
    {
        if ($request instanceof IncomingRequest){

            try {
                // refresh token/session jika masih ada
                $this->sessionTokenManager->refresh();

                // ambil session user
                $token = $this->configurationResolver->getTokenStorage()->getToken();

                // cek authorization
                $status = $this->decisionManager->decide($token,$arguments,null,true);


                if ($status==false){

                    $this->logger->info("user mencoba mengakses halaman {$request->getPath()}",
                        [
                            'user'=>$token->getUserIdentifier(),
                            'roles'=>$token->getRoleNames()
                        ]);

                    return redirect()->to($this->loginPath)->with("message","not authoritated");
                }

                $this->logger->info("user berhasil mengakses halaman",
                    [
                        'user'=>$token->getUserIdentifier(),
                        'roles'=>$token->getRoleNames()
                    ]);

            }catch (TokenNotFoundException $exception){

                return redirect()->to($this->loginPath)->with('message',$exception->getMessage());
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // TODO: Implement after() method.
    }
}