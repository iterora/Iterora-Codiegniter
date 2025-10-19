<?php

namespace App\Exception;

use CodeIgniter\Debug\BaseExceptionHandler;
use CodeIgniter\Debug\ExceptionHandlerInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class ExampleExceptionApi extends \RuntimeException
{
    public function __construct(string $message)
    {
        $this->code = 409;
        parent::__construct($message);
    }
}