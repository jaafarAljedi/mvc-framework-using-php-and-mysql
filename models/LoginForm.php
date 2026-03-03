<?php
namespace app\models;

use app\core\Application;
use app\core\Model;
class LoginForm extends Model{
    public string $email = '';
    public string $password = '';
    public function rules(){
        return [
            'email' => [self::RULE_REQUIRED, self::RULE_EMAIL],
            'password' => [self::RULE_REQUIRED]
        ];
    }
    
    public function login():bool{
        //finding an user in the db
        $user=(new User())->findOne(['email'=>$this->email]);
        //if the user does not exists we show an error message
        if(!$user){
            $this->addError('email', 'user does not exists');
            return false;
        }
        //ifth password is incorrect we show error message
        if(!password_verify($this->password,$user->password)){
            $this->addError('password', 'password is incorrect');
            return false;
        }
        //if the user is found and the password is right we login the user 
        return Application::$app->login($user);
    }
    public function errorMessages(){}
    public function labels(): array{
        return [
            'email' => 'email',
            'password' => 'Password'
        ];
    }

}