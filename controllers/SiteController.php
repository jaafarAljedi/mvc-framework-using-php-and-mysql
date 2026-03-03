<?php
namespace app\controllers;

use app\core\Application;
use app\core\Controller;
use app\core\Request;
use app\core\Controlller;
use app\core\Response;
use app\models\ContactForm;
//having the functions to be execued on a specific path
class SiteController extends Controller
{
    public function home()
    {
        
        $user=Application::$app->user;
        $username='to our page';
        if($user){
            $username=$user->getDisplayName();
        }
        $params = [
            'name' => $username
        ];
        return $this->render('home', $params);
    }
    public static function contact( Request $request,Response $response)
    {
        $contact = new ContactForm();
        if($request->isPost()){
            $contact->loadData($request->getBody());
            if($contact->validate()&&$contact->send()){
                Application::$app->session->setFlashMessage('success', 'thanks for cantacting us');
                $response->redirect('/public/');
            }
        }
        return Application::$app->router->renderView('contact',[
            'model'=>$contact
        ]);
    }
}