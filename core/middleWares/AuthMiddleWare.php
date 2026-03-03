<?php
namespace app\core\middleWares;

use app\core\Application;
use app\core\exceptions\ForbiddenException;
class AuthMiddleWare extends BaseMiddleWare{
    public array $actions;
    public function __construct($actions){
        $this->actions = $actions;
    }
    public function execute(){
        if(Application::isGeust()){
            if(empty($this->actions)||in_array(Application::$app->controller->action,$this->actions)){
                throw new ForbiddenException();
            }
        }
    }
}