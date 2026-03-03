<?php
namespace app\core;
//this class will implement ORM by mapping user model to the db
abstract class DbModel extends Model
{
    abstract public function tableName(): string;
    abstract public function attributes(): array;
    abstract public function primaryKey(): string;
    public function save()
    {
        //returning the table name we want to insert in it 
        $tableName = $this->tableName();
        //retrieving the attributes we want to insert in the table
        $attributes = $this->attributes();
        //parameters for the placeholders of the insert statement 
        $params = array_map(fn($attribute) => ":$attribute", $attributes);
        //suing implode to crack the string into seperated :$param and column names  
        $statement = self::prepare("insert into $tableName(" . implode(',', $attributes) . ")values(" . implode(',', $params) . ")");
        //binding values to the statement to avoid sql injection attacks
        foreach ($attributes as $attribute) {
            $statement->bindValue(":$attribute", $this->{$attribute});
        }
        $statement->execute();
        return true;
    }
    //just a shorter way of calling prepare :)
    public static function prepare($sql)
    {
        return Application::$app->dataBase->pdo->prepare($sql);
    }
    public function findOne($whatToFind){//whatToFind is an associative array like 'email'=>example@gmail.com
        //static refers to the class that calls the findOne method
        $tableName = static::tableName();
        //array_keys returns all the keys of the array
        $attributes = array_keys($whatToFind);
        //merging the mapped values to be like email=:email AND firstname=:firstname.....
       $whereCondition =implode("AND",array_map(fn($attr) => "$attr = :$attr", $attributes));
        $statement=self::prepare("select * from $tableName where $whereCondition");
        foreach($whatToFind as $key=>$value){
            $statement->bindvalue(":$key", $value);
        }
        $statement->execute();
        //returning the next row of the sql statement as an instance of the class that called the function
        return $statement->fetchObject(static::class);
        
    }
}