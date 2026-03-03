<?php
namespace app\models;

use app\core\UserModel;
class User extends UserModel
{
    public const STATUS_INACTIVE = 0;
    public const STATUS_ACTIVE = 1;

    public const STATUS_DELETED = 2;

    //defining the rules for validating the data

    public int $id;
    public $created_at;
    public string $firstname = "";
    public string $lastname = "";
    public string $email = "";
    public string $password = "";
    public string $confirmPassword = "";
    public int $status = self::STATUS_INACTIVE;
    public function save()
    {
        $this->status = self::STATUS_INACTIVE;
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);
        return parent::save();

    }
    public function rules()
    {
        //defining the rules for each property
        return [
            'firstname' => [self::RULE_REQUIRED],
            'lastname' => [self::RULE_REQUIRED],
            //we put the unique rule on the user class which  is the user table
            'email' => [self::RULE_REQUIRED, self::RULE_EMAIL, [self::RULE_UNIQUE, 'class' => self::class]],
            'password' => [self::RULE_REQUIRED, [self::RULE_MIN, 'min' => 8], [self::RULE_MAX, 'max' => 24]],
            'confirmPassword' => [self::RULE_REQUIRED, [self::RULE_MATCH, 'match' => 'password']]
        ];
    }
    
    public function errorMessages()
    {
        return [
            self::RULE_REQUIRED => 'This field is required',
            self::RULE_EMAIL => 'This field must be a valid email address',
            self::RULE_MIN => 'Min length of this field must be {min}',
            self::RULE_MAX => 'Max length of this field must be {max}',
            self::RULE_MATCH => 'This field must be the same as {match}',
            self::RULE_UNIQUE => '{field} already exists'
        ];
    }
    public function tableName(): string
    {
        return 'users';
    }
    //those are the information of the user to be inserted in the db 
    public function attributes(): array
    {
        return ['firstname', 'lastname', 'email', 'password', 'status'];
    }
    public function labels(): array
    {
        return [
            'firstname' => 'first name',
            'lastname' => 'last name',
            'email' => 'email',
            'password' => 'password',
            'confirmPassword' => 'confirm password'
        ];
    }
    public function getLabel($attribute)
    {
        return $this->labels()[$attribute] ?? $attribute;
    }
    public function primaryKey(): string{
        //the primary key of the user is the id
        return 'id';
    }
    public function getDisplayName(): string{
        return $this->firstname . ' ' . $this->lastname;
    }
}