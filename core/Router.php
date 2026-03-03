<?php
namespace app\core;

use app\core\exceptions\NotFoundException;
class Router
{
    public ?Request $request;
    protected array $routes;
    private Response $response;
    public function __construct(Request $request, Response $response)
    {
        $this->response = $response;
        $this->request = $request;
    }
    public function get($path, $callback)
    {
        //adding the callback function to the right path and request method
        $this->routes['get'][$path] = $callback;
    }
    public function post($path, $callback)
    {
        $this->routes['post'][$path] = $callback;
    }
    public function resolve()
    {
        //retrieve the path from the request class
        $path = $this->request->getPath();
        //retrieve the method from request class
        $method = $this->request->method();
        //assigning the proper callback function to the route
        $callback = $this->routes[$method][$path] ?? false;
        if ($callback === false) {
            //setting the response code to 404 to indicate that the page is not found
            $this->response->setStatusCode(404);
            //rendering the Error view to the page
            throw new NotFoundException();
        }
        if (is_string($callback)) {
            return $this->renderView($callback);
        }
        //if the callback is array then we need to create an instance from the class then executing the callback using the instance 
        if (is_array($callback)) {
            //creating an instance from the controller class
            Application::$app->setController(new $callback[0]);
            //the action is the method to be executed and we'll  need it in the middlewares to know the action 
            Application::$app->controller->action = $callback[1];
            //executing the middlewares before calling the contoller method 
            foreach(Application::$app->controller->middleWares as $middleware ){
                $middleware->execute();
            }
            $callback[0] = Application::$app->getController();
        }
        //executing the callback function 
        return call_user_func($callback, $this->request,$this->response);
    }
    public function renderView(string $view, array $params = [])
    {
        return Application::$app->view->renderView($view, $params);
    }
    public function layoutContent()
    {
        return Application::$app->view->layoutContent();
    }
    public function renderOnlyView($view, $params)
    {
        return Application::$app->view->renderOnlyView($view, $params);
    }

}