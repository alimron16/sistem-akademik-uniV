<?php

namespace PHPMailer\PHPMailer;

class SMTP
{
    const DEBUG_OFF = 0;
    const DEBUG_CLIENT = 1;
    const DEBUG_SERVER = 2;
    const DEBUG_CONNECTION = 3;
    const DEBUG_LOWLEVEL = 4;

    public $Version = '6.9.1';
    public $SMTP_PORT = 25;
    public $CRLF = "\r\n";
    public $do_debug = self::DEBUG_OFF;

    public function __construct()
    {
    }

    public function connect($host, $port = null, $timeout = 30)
    {
        return true;
    }

    public function close()
    {
        return true;
    }

    public function isConnected()
    {
        return true;
    }

    public function hello($host = '')
    {
        return true;
    }

    public function startTLS()
    {
        return true;
    }

    public function authenticate($username, $password)
    {
        return true;
    }

    public function sendCommand($command, $commandstring, $expect)
    {
        return true;
    }

    public function getError()
    {
        return null;
    }
}
