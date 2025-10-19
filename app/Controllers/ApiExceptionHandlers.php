<?php

namespace App\Controllers;

use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Debug\BaseExceptionHandler;
use CodeIgniter\Debug\ExceptionHandlerInterface;
use CodeIgniter\HTTP\Exceptions\ExceptionInterface;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class ApiExceptionHandlers extends BaseExceptionHandler implements ExceptionHandlerInterface
{

    public function handle(Throwable $exception, RequestInterface $request, ResponseInterface $response, int $statusCode, int $exitCode):void
    {
        if ($request instanceof IncomingRequest) {
            $response->setJSON([
                'success'=>false,
                'code'=>$exception->getCode()??500,
                'message'=>$exception->getMessage(),
                'data'=>null,
                'error'=>$exception->getMessage(),
                'meta'=>[
                    'path'=>current_url()
                ]
            ])->setStatusCode($exception->getCode()??500)->send();
        }
    }
}
