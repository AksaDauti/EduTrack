<?php
require_once __DIR__ . '/../data/Database.php';
require_once __DIR__ . '/AuthService.php';
require_once __DIR__ . '/Router.php';

// M1 - Nxenesit dhe klasat
require_once __DIR__ . '/../data/nxenesit/INxenesiRepository.php';
require_once __DIR__ . '/../data/nxenesit/NxenesiRepository.php';
require_once __DIR__ . '/../business/nxenesit/INxenesiService.php';
require_once __DIR__ . '/../business/nxenesit/NxenesiService.php';

class Bootstrap
{
    public static function start()
    {
        try {
            $database = Database::getInstance();
            $pdo = $database->getConnection();

            $authService = new AuthService($pdo);
            $router = new Router();

            // Krijimi i sherbimit M1
            $nxenesiRepository = new NxenesiRepository($pdo);
            $nxenesiService = new NxenesiService($nxenesiRepository);

            return [
                'pdo' => $pdo,
                'authService' => $authService,
                'router' => $router,
                'nxenesiService' => $nxenesiService
            ];

        } catch (PDOException $e) {
            die("Gabim ne lidhjen me databazen: " . $e->getMessage());
        }
    }
}