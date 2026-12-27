<?php
class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct()
    {

     $config = require __DIR__ . '/../config.php';
        

        $db = $config['database'];

        $dsn = "mysql:host=" . $db['host'] .
               ";dbname=" . $db['dbname'] .
               ";charset=" . $db['charset'];

        $this->connection = new PDO(
            $dsn,
            $db['username'],
            $db['password']
        );

        $this->connection->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
