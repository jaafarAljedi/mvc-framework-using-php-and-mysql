<?php
namespace app\core;
use app\models\RegisterModel;
abstract class Model
{
    public const RULE_REQUIRED = 'required';
    public const RULE_EMAIL = 'email';
    public const RULE_MIN = 'min';
    public const RULE_MAX = 'max';
    public const RULE_MATCH = 'match';
    //to make sure the email is unique
    public const RULE_UNIQUE = 'unique';

    public array $errors = [];
    abstract public function rules();
    public function validate()
    {
        foreach ($this->rules() as $attribute => $rules) {
            $value = $this->{$attribute};
            foreach ($rules as $rule) {
                $ruleName = $rule;
                if (is_array($ruleName)) {
                    $ruleName = $rule[0];
                }
                //applaying required rule to the attributes
                if ($ruleName === self::RULE_REQUIRED && !$value) {
                    $this->addErrorForRule($attribute, self::RULE_REQUIRED, $rule);
                }
                if ($ruleName === self::RULE_EMAIL && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addErrorForRule($attribute, self::RULE_EMAIL, $rule);
                }
                if ($ruleName === self::RULE_MIN && strlen($value) < $rule['min']) {
                    $this->addErrorForRule($attribute, self::RULE_MIN, $rule);
                }
                if ($ruleName === self::RULE_MAX && strlen($value) > $rule['max']) {
                    $this->addErrorForRule($attribute, self::RULE_MAX, $rule);
                }
                if ($ruleName === self::RULE_MATCH && $value !== $this->{$rule['match']}) {
                    $rule['match'] = $this->getLabel($rule['match']);
                    //passing the rule which is an array associated to the contant so we can put the message right
                    $this->addErrorForRule($attribute, self::RULE_MATCH, $rule);
                }
                if ($ruleName === self::RULE_UNIQUE) {
                    $className = $rule['class'];
                    $uniqueAttribute = $rule['attribute'] ?? $attribute;
                    $tableName = $className::tableName();
                    $query = "select * from users where $uniqueAttribute=:attr";
                    $statement = Application::$app->dataBase->pdo->prepare($query);
                    $statement->bindValue(':attr', $value);
                    $statement->execute();
                    //returning the row as object if it exists
                    $record = $statement->fetchObject();
                    //adding the error if the $attribute allready exists
                    if ($record) {
                        $this->addErrorForRule($attribute, self::RULE_UNIQUE, ['field' => $this->getLabel($attribute)]);
                    }

                }
            }
        }
        return $this->errors === [];
    }
    abstract public function errorMessages();
    public function loadData($data)
    {
        //iterating over the dta to asign it to  the right property
        foreach ($data as $key => $value) {
            //checking if there is a property called {$key} int the model
            if (property_exists($this, $key)) {
                //assigning the value to the property
                $this->{$key} = $value;
            }
        }
    }

    public function addErrorForRule(string $attribute, string $rule, $params = [])
    {
        $messages = $this->errorMessages()[$rule] ?? '';
        if (is_array($params)) {
            foreach ($params as $key => $value) {
                $messages = str_replace("{{$key}}", $value, $messages);
            }
        }
        $this->errors[$attribute][] = $messages;
    }
    public function addError(string $attribute, string $message)
    {
        $this->errors[$attribute][] = $message;
    }

    public function hasError($attribute)
    {
        return $this->errors[$attribute] ?? false;
    }
    public function getFirstError($attribute)
    {
        return $this->errors[$attribute][0] ?? '';
    }
    public function labels(): array
    {
        return [];
    }
    public function getLabel($attribute)
    {
        return $this->labels()[$attribute] ?? $attribute;
    }
}