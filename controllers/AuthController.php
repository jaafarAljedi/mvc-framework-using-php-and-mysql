<?php
namespace app\controllers;

use app\core\Controller;
use app\core\middleWares\AuthMiddleWare;
use app\core\Request;
use app\core\Response;
use app\models\LoginForm;
use app\models\User;
use app\core\Application;
class AuthController extends Controller
{
    public function __construct(){
        $this->registerMiddleWare(new AuthMiddleWare(['profile']));
    }
    public function login(Request $request)
    {
        $loginForm = new LoginForm();
        
        if($request->isPost()){
            //loading the data that is submitted 
            $loginForm->loadData($request->getBody());
            //checking if the login is valid andcan be logged 
            if($loginForm->validate()&&$loginForm->login()){
                //redirecting to the home page 
                Application::$app->response->redirect('/public/');
                
                return;
            }
        }
        $this->setLayout('auth');
        return $this->render('login',[
            'model'=>$loginForm
        ]);
    }
    public function register(Request $request)
    {
        $user = new User();

        if ($request->isPost()) {

            $user->loadData($request->getBody());
            if ($user->validate() && $user->save()) {
                Application::$app->session->setFlashMessage('success', 'acount rigestered successfully');
                Application::$app->response->redirect('/public/');

            }
            //passing the model to the view to show the erors
            return $this->render('register', [
                'model' => $user
            ]);
        }
        //cahnging to the proper layout for the auth pages
        $this->setLayout('auth');
        return $this->render('register', [
            'model' => $user
        ]);
    }
    public function logout(Request $request,Response $response){
        Application::$app->logout();
        $response->redirect('/public/');
    }

    public function profile(){

        Application::$app->view->pageTitle = '';
        
       return  $this->render('profile');
    }
}