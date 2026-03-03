<?php
namespace app\core;
//instead of using the SERVER var we're gonna use a request class to get the path and the method 
class Request
{
    public function getPath()
    {
        //REQUEST_URI returns the path of the url
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        //search  the $path for ? mark and return the index of it
        $pos = strpos($path, '?');
        if ($pos === false) {
            return $path;
        }
        //removing the ? mark from the path
        $path = substr($path, 0, $pos);
        return $path;
    }
    public function method()
    {

        return strtolower($_SERVER['REQUEST_METHOD']);
    }
    public function getBody()
    {
        $body = [];
        if ($this->method() === 'get') {
            foreach ($_GET as $key => $value) {
                #storing the data after filtering it using filter_input method 
                $body[$key] = filter_input(INPUT_GET, $key, FILTER_SANITIZE_SPECIAL_CHARS);
            }

        }
        if ($this->method() === 'post') {
            foreach ($_POST as $key => $value) {
                #storing the data after filtering it using filter_input method 
                $body[$key] = filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS);
            }

        }
        return $body;
    }
    public function isGet()
    {
        return $this->method() === 'get';
    }
    public function isPost()
    {
        return $this->method() === 'post';
    }
}