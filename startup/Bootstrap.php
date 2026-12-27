<?php
require_once __DIR__ . '/../data/Database.php';
require_once __DIR__ . '/AuthService.php';
require_once __DIR__ . '/Router.php';

// M1 - Nxenesit dhe klasat
require_once __DIR__ . '/../data/nxenesit/INxenesiRepository.php';
require_once __DIR__ . '/../data/nxenesit/NxenesiRepository.php';
require_once __DIR__ . '/../business/nxenesit/INxenesiService.php';
require_once __DIR__ . '/../business/nxenesit/NxenesiService.php';

// M3 - Aktivitetet dhe njoftimet
require_once __DIR__ . '/../data/njoftimet/INjoftimiRepository.php';
require_once __DIR__ . '/../data/njoftimet/njoftimiRepository.php';
require_once __DIR__ . '/../business/njoftimet/INjoftimiService.php';
require_once __DIR__ . '/../business/njoftimet/NjoftimiService.php'; 

// M3 - Aktivitetet
require_once __DIR__ . '/../data/aktivitetet/IAktivitetiRepository.php';
require_once __DIR__ . '/../data/aktivitetet/AktivitetiRepository.php';
require_once __DIR__ . '/../business/aktivitetet/IAktivitetiService.php';
require_once __DIR__ . '/../business/aktivitetet/AktivitetiService.php';

// M3 - Controllers
require_once __DIR__ . '/../presentation/progresi/NjoftimiController.php';
require_once __DIR__ . '/../presentation/progresi/AktivitetiController.php';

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

            // Krijimi i sherbimit M3 - Njoftimet
            $njoftimiRepository = new NjoftimiRepository($pdo);
            $njoftimiService = new NjoftimiService($njoftimiRepository);

            // Krijimi i sherbimit M3 - Aktivitet
            $aktivitetiRepository = new AktivitetiRepository($pdo);
            $aktivitetiService = new AktivitetiService($aktivitetiRepository);
            
            // Krijimi i controller-ave M3
            $njoftimiController = new NjoftimiController($njoftimiService);
            $aktivitetiController = new AktivitetiController($aktivitetiService);

            // Regjistrimi i rrugeve M3
            $router->register('POST', '/njoftim/krijo', function () use ($njoftimiController) {
                $njoftimiController->krijoNjoftim();
            });
            $router->register('POST', '/njoftim/lexo', function () use ($njoftimiController) {
            $njoftimiController->shenoSiTeLexuar();
            });

            
            $router->register('POST', '/aktivitet/krijo', function () use ($aktivitetiController) {
                $aktivitetiController->krijoAktivitet();
            });
            return [
                'pdo' => $pdo,
                'authService' => $authService,
                'router' => $router,
                'nxenesiService' => $nxenesiService,
                'njoftimiService' => $njoftimiService,
                'aktivitetiService' => $aktivitetiService
            ];

        } catch (PDOException $e) {
            die("Gabim ne lidhjen me databazen: " . $e->getMessage());
        }
    }
}