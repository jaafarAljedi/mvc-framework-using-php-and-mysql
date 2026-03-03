<?php
require_once __DIR__ . '/vendor/autoload.php';
//using the dotenv class to load the information from the env file
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
use app\core\Application;
//creating the config array which contains the properties for the db connenction and other configuration properties 
$config = [
    'db' => [
        'dsn' => $_ENV['DB_DSN'],
        'username' => $_ENV['DB_USER'],
        'password' => $_ENV['DB_PASSWORD'],
    ]
];
$app = new Application(__DIR__, $config);
$app->dataBase->applyMigrations();