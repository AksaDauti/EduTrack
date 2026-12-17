<?php
class Bootstrap
{
    public static function start()
    {
        $config = require __DIR__ . '/../config.php';

        try {
            $db = $config['database'];

            $dsn = "mysql:host=" . $db['host'] .
                   ";dbname=" . $db['dbname'] .
                   ";charset=" . $db['charset'];

            $pdo = new PDO(
                $dsn,
                $db['username'],
                $db['password']
            );

            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $pdo;

        } catch (PDOException $e) {
            die("Gabim ne lidhjen me databazen: " . $e->getMessage());
        }
    }
}