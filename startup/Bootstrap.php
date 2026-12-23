<?php
require_once __DIR__ . '/../data/Database.php';
require_once __DIR__ . '/AuthService.php';
require_once __DIR__ . '/Router.php';

class Bootstrap
{
    public static function start()
    {
        try {
            $database = Database::getInstance();
            $pdo = $database->getConnection();

            $authService = new AuthService($pdo);
            $router = new Router();

            return [
                'pdo' => $pdo,
                'authService' => $authService,
                'router' => $router
            ];

        } catch (PDOException $e) {
            die("Gabim ne lidhjen me databazen: " . $e->getMessage());
        }
    }
}