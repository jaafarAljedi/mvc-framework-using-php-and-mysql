<?php

use app\core\Application;
class m0001_initial
{
    //up method for applying th megration
    public function up()
    {

        $db = Application::$app->dataBase;
        //creating the users table which represents applying the migration
        $sql = "create table if not exists users(
                id int auto_increment primary key,
                email varchar(255) not null,
                firstname varchar(255) not null,
                lastname varchar(255) not null,
                status tinyint not null,
                created_at timestamp default current_timestamp
        )ENGINE=INNODB;";
        $db->pdo->exec($sql);
    }
    //down method for reversing the megration 
    public function down()
    {
        $db = Application::$app->dataBase;
        //droping the users table which represents reversing the migration 
        $sql = "drop table if exists users";
        $db->pdo->exec($sql);
    }
}