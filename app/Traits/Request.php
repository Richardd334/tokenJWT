<?php
namespace App\Traits;

trait Request
{
    public $headers;
    public $body;

    function __construct()
    {
        // Constructor can be empty or used for initialization if needed
        $this->headers = getallheaders();
        $this->body = json_decode(file_get_contents('php://input'), true);
    }

    function body(){
        $this->headers;
        return $this->body;
    }

    
    public function getMethod()
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function getUri()
    {
        return $_SERVER['REQUEST_URI'];
    }
}