<?php
namespace app\core;
class Session
{
    protected const FLASH_KEY = 'flash_messages';
    public function __construct()
    {
        //starting the session
        session_start();
        //getting the message from the session global variable
        $flashMessages = $_SESSION[self::FLASH_KEY] ?? [];
        //we put the & to change hte referrence not a copy
        foreach ($flashMessages as $key => &$flashMessage) {
            //mark the message to be removed after one request
            $flashMessage['remove'] = true;
        }
        $_SESSION[self::FLASH_KEY] = $flashMessages;
    }
    public function setFlashMessage($key, $message)
    {
        $_SESSION[self::FLASH_KEY][$key] = [
            'remove' => false,
            'value' => $message
        ];
    }
    public function getFlashMessage($key)
    {
        //returning the value of the flash message
        return $_SESSION[self::FLASH_KEY][$key]['value'] ?? false;
    }
    public function __destruct()
    {
        //iterate over marked to be removed and remove them
        $flashMessages = $_SESSION[self::FLASH_KEY] ?? [];
        //we put the & to change hte referrence not a copy
        foreach ($flashMessages as $key => &$flashMessage) {
            if ($flashMessage['remove']) {
                unset($flashMessages[$key]);
            }

        }
        //changing the acual session variable with the updated content
        $_SESSION[self::FLASH_KEY] = $flashMessages;
    }
    public function set($key,$value){
        $_SESSION[$key] = $value;
    }
    public function get($key){
        return $_SESSION[$key] ?? false;
    }
    public function remove($key){
        unset($_SESSION[$key]);
    }
}