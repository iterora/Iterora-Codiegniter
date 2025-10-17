<?php

namespace App\ApplicationConfiguration;

use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use Monolog\Handler\RotatingFileHandler;
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;

/*
 * Konfigurasi untuk monolog config
 * */
class MonologConfiguration
{
    private static ?Logger $securityLog=null;
    private static ?Logger $applicationLog=null;
    private static ?IncomingRequest $request=null;


    /**
     * Ini sudah di panggil pada config/Events.php
     * @param IncomingRequest $request
     * @return void
     */
    public static function init (IncomingRequest $request)
    {
        self::$request = $request;
    }

    public static function getApplicationLogger()
    {
        if (self::$applicationLog==null){

            self::$applicationLog = self::getConfig('application',self::$request,false);
        }
        return self::$applicationLog;
    }

    public static function getSecurityLogger()
    {
        if (self::$securityLog==null){
            self::$securityLog = self::getConfig('security',self::$request,false);
        }
        return self::$securityLog;
    }

    private static function getConfig(string $channel,IncomingRequest $request,bool $productionLog=false): Logger
    {
        $logger = new Logger($channel);

        // apabila di setting log production maka akan diberikan log file
        if ($productionLog){
            // handler untuk file log
            // rotasi 7 file untuk 7 hari
            $handler = new RotatingFileHandler(
                WRITEPATH . "logs/{$channel}.log",
                7,Level::Debug);

            // menggunakan custom json agar format yang tampil bagus
            $formatter = new CustomJsonFormatter();
            $handler->setFormatter($formatter);

            // pasang handler & processor
            $logger->pushHandler($handler);
            $logger->pushProcessor(new RequestProcessor($request));
        }else{
            $streamHandler  = new StreamHandler("php://stderr");
            $logger->pushHandler($streamHandler);
        }

        return $logger;
    }
}