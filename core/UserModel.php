<?php
namespace app\core;
abstract class UserModel extends DbModel{
    //abstract method to get the real name of the user
    abstract public function getDisplayName(): string;
}