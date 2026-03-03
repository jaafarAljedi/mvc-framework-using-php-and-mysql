<?php
namespace app\core;

use app\core\MiddleWares\BaseMiddleWare;
class Controller
{
    /**
     * 
     * @var \app\core\middleWares\BaseMiddleWare[]
     */
    public array $middleWares = [];
    public string $layout = 'main';
    public string $action = '';
    public function render($view, $params = [])
    {
        return Application::$app->router->renderView($view, $params);
    }
    public function setLayout($layout)
    {
        $this->layout = $layout;
    }
    public function registerMiddleWare(BaseMiddleWare $middleWare){
        $this->middleWares[] = $middleWare;
    }
}