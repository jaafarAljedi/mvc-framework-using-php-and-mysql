<?php
namespace app\core;

use app\core\exceptions\ForbiddenException;
use app\models\User;
use Exception;
class Application
{
    public string $layout = 'main';
    public string $userClass;
    public Router $router;
    public Request $request;
    public Response $response;
    public static string $rootDir;
    public ?Controller $controller = null;
    public DataBase $dataBase;
    public Session $session;
    //making the app instance static and public to be accessed anywhere in the scripts
    public static Application $app;
    public ?DbModel $user;
    public View $view;
    public function __construct($rootPath, array $config)
    {
        //making the root folder static and public so it can be accessed anywhere in the app
        self::$rootDir = $rootPath;
        self::$app = $this;
        $this->request = new Request();
        $this->response = new Response();
        $this->router = new Router($this->request, $this->response);
        $this->dataBase = new DataBase($config['db']);
        $this->session = new Session();
        $this->userClass = $config['userClass'];
        $primaryKeyValue = $this->session->get('user');
        if ($primaryKeyValue) {
            $primaryKey = (new $this->userClass())->primaryKey();
            $this->user = (new $this->userClass())->findOne([$primaryKey => $primaryKeyValue]);
        } else {
            $this->user = null;
        }
        $this->view = new View();
    }
    public function run()
    {
        //instead of putting the try and catch in the resolve method we put it in here
        try {
            //resolve method returns the function of the route"path" which is redering the content
            echo $this->router->resolve();
        }catch(Exception $e){
            $this->response->setStatusCode($e->getCode());
            echo $this->router->renderView('_error',[
                'exception'=>$e
            ]);
        }
    }
    public function setController(Controller $controller)
    {
        $this->controller = $controller;
    }
    public function getController(): ?Controller
    {
        return $this->controller;
    }
    //the user is logged in by adding him to the session
    public function login(DbModel $user)
    {
        $this->user = $user;
        $primaryKey = $user->primaryKey();
        $primaryKeyValue = $user->{$primaryKey};
        $this->session->set('user', $primaryKeyValue);
        return true;
    }
    //logging out by removing the user from the session
    public function logout()
    {
        $this->user = null;
        $this->session->remove('user');
    }
    //if the user does not exists that mean he's a geust
    public static function isGeust(){
        return !self::$app->user;
    }
    
}