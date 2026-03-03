<?php
namespace app\core\exceptions;
class ForbiddenException extends \Exception{
    protected $code = 403;
    protected $message = 'you don\'t have permission to access this page :( ';
    
}