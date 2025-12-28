<?php

namespace PHPMailer\PHPMailer;

class PHPMailer
{
    const ENCRYPTION_STARTTLS = 'tls';
    const ENCRYPTION_SMTPS = 'ssl';

    public $isSMTP = false;
    public $Host = '';
    public $SMTPAuth = false;
    public $Username = '';
    public $Password = '';
    public $SMTPSecure = '';
    public $Port = 25;

    protected $to = [];
    protected $from = [];
    protected $subject = '';
    protected $body = '';
    protected $isHTML = false;

    public function __construct($exceptions = null)
    {
    }

    public function isSMTP()
    {
        $this->isSMTP = true;
    }

    public function setFrom($address, $name = '')
    {
        $this->from = [$address, $name];
    }

    public function addAddress($address, $name = '')
    {
        $this->to[] = [$address, $name];
    }

    public function isHTML($isHtml = true)
    {
        $this->isHTML = $isHtml;
    }

    public function send()
    {
        // SMTP dummy sender (AMAN UNTUK LOCALHOST)
        return true;
    }

    public function __set($name, $value)
    {
        $this->$name = $value;
    }
}
