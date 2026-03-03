<?php
namespace app\core;
class View
{
    public string $pageTitle = '';
    public function renderOnlyView($view, $params)
    {
        foreach ($params as $key => $value) {
            //$key eg 'name'=> $$key will be $name as a variable
            $$key = $value;
        }
        ob_start();
        //when including the view file the variabels will be replaced with thier values
        include_once Application::$rootDir . "/../views/$view.php";
        return ob_get_clean();
    }
    public function layoutContent()
    {
        //default layout if the controller is not set
        $layout = Application::$app->layout;
        if (Application::$app->controller) {
            //getting the layout from the controller 
            $layout = Application::$app->getController()->layout;
        }
        //starting buffer and storing the content in it
        ob_start();
        include_once Application::$rootDir . "/../views/layouts/$layout.php";
        //returning the buffer content and clearing it
        return ob_get_clean();
    }
    public function renderView(string $view, array $params = [])
    {
        //content of the view
        $viewContent = $this->renderOnlyView($view, $params);
        //content of the layout
        $layoutContent = $this->layoutContent();
        //replacing the placeholder {{content}} with the content of the view 
        return str_replace('{{content}}', $viewContent, $layoutContent);
    }

}