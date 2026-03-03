<?php

use app\core\Application;
class m0002_add_password_column
{
    public function up()
    {
        $db = Application::$app->dataBase;
        $db->pdo->exec("alter table users add column password varchar(255) not null");
    }
    public function down()
    {
        $db = Application::$app->dataBase;
        $db->pdo->exec("alter table users drop column password varchar(255) not null");
    }
}