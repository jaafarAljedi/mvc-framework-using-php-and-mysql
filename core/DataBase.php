<?php
namespace app\core;
//this class will use singleton design pattern to use single instance across the application
class DataBase
{
    public \PDO $pdo;
    //config is for te db connection
    public function __construct(array $config)
    {
        $dsn = $config['dsn'] ?? '';
        $username = $config['username'] ?? '';
        $password = $config['password'] ?? '';
        $this->pdo = new \PDO($dsn, $username, $password, );
        //to make the pdo throw an error if any error happens
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    }
    public function applyMigrations()
    {
        //creating the megration table if not exists
        $this->createMigrationsTable();
        //retrieving the applied migrations from the db table  
        $appliedMigrations = $this->getAppliedMigrations();
        $newMigrations = [];
        $files = scandir(Application::$rootDir . '/migrations');
        //finding the migrations to apply
        $toApplyMigrations = array_diff($files, $appliedMigrations);
        foreach ($toApplyMigrations as $migration) {
            if ($migration !== "." && $migration !== "..") {
                //adding the migration file that need to be executed
                require_once Application::$rootDir . '/migrations/' . $migration;
                //getting the file name without the extention whch is the class name
                $className = pathinfo($migration, PATHINFO_FILENAME);
                $instance = new $className();
                $instance->up();
                $newMigrations[] = $migration;
            }
        }
        if (!empty($newMigrations)) {
            $this->saveMigrations($newMigrations);
        } else {
            echo "all applied";
        }
    }
    public function createMigrationsTable()
    {
        //executing an sql statement for creating migrations table
        $this->pdo->exec("create table if not exists migrations(
            id int auto_increment primary key,
            migration varchar(255),
            created_at timestamp default current_timestamp
        )ENGINE=INNODB;");
    }
    public function getAppliedMigrations()
    {
        $query = "select migration from migrations";
        $st = $this->pdo->query($query);
        //returning the migrations from the table as a 1D arrary
        $migrations = $st->fetchAll(\PDO::FETCH_COLUMN);
        return $migrations;
    }
    //adding the a
    public function saveMigrations(array $migrations = [])
    {
        $query = "insert into migrations(migration) values(:migration)";
        $st = $this->pdo->prepare($query);
        foreach ($migrations as $migration) {
            $st->bindValue(':migration', $migration);
            $st->execute();
        }
    }
}