<?php
namespace app\core;
class Response
{
    public function setStatusCode(int $code)
    {
        //changing the response code
        http_response_code($code);
    }
    public function redirect(string $path)
    {
        header("Location:$path");
    }
}