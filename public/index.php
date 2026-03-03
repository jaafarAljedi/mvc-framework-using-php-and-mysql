<?php
use app\models\User;
require_once __DIR__ . '/../vendor/autoload.php';
//using the dotenv class to load the information from the env file
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();
use app\controllers\AuthController;
use app\controllers\SiteController;
use app\core\Application;
//creating the config array which contains the properties for the db connenction and other configuration properties 
$config = [
    'userClass' => User::class,
    'db' => [
        'dsn' => $_ENV['DB_DSN'],
        'username' => $_ENV['DB_USER'],
        'password' => $_ENV['DB_PASSWORD'],
    ]
];
$app = new Application(__DIR__, $config);
//making a new route with a get function for the home page
$app->router->get('/public/', [SiteController::class, 'home']);
$app->router->get('/public/contact', [SiteController::class, 'contact']);
//passing an array with a controller class  then the call_user_func will call the function of the specified class 
$app->router->post('/public/contact', [SiteController::class, 'contact']);
$app->router->get('/public/login', [AuthController::class, 'login']);
$app->router->post('/public/login', [AuthController::class, 'login']);
$app->router->get('/public/register', [AuthController::class, 'register']);
$app->router->post('/public/register', [AuthController::class, 'register']);
$app->router->get('/public/logout', [AuthController::class, 'logout']);
$app->router->get('/public/profile', [AuthController::class, 'profile']);
$app->run();