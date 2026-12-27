
<?php

require_once __DIR__ . '/../data/Database.php';
require_once __DIR__ . '/AuthService.php';
require_once __DIR__ . '/Router.php';

// M1 - Nxenesit dhe klasat
require_once __DIR__ . '/../data/nxenesit/INxenesiRepository.php';
require_once __DIR__ . '/../data/nxenesit/NxenesiRepository.php';
require_once __DIR__ . '/../business/nxenesit/INxenesiService.php';
require_once __DIR__ . '/../business/nxenesit/NxenesiService.php';

// M2 - Progresi dhe notat
require_once __DIR__ . '/../data/progresi/INotaRepository.php';
require_once __DIR__ . '/../data/progresi/NotaRepository.php';
require_once __DIR__ . '/../business/progresi/NotaObserver.php';
require_once __DIR__ . '/../business/progresi/ProgresiReport.php';
require_once __DIR__ . '/../business/progresi/IProgresiService.php';
require_once __DIR__ . '/../business/progresi/ProgresiService.php';
require_once __DIR__ . '/../presentation/BaseController.php';
require_once __DIR__ . '/../presentation/progresi/ProgresiController.php';

// M3 - Njoftimet
require_once __DIR__ . '/../data/njoftimet/INjoftimiRepository.php';
require_once __DIR__ . '/../data/njoftimet/NjoftimiRepository.php';
require_once __DIR__ . '/../business/njoftimet/INjoftimiService.php';
require_once __DIR__ . '/../business/njoftimet/NjoftimiService.php';

// M3 - Aktivitetet
require_once __DIR__ . '/../data/aktivitetet/IAktivitetiRepository.php';
require_once __DIR__ . '/../data/aktivitetet/AktivitetiRepository.php';
require_once __DIR__ . '/../business/aktivitetet/IAktivitetiService.php';
require_once __DIR__ . '/../business/aktivitetet/AktivitetiService.php';

// M3 - Controllers
require_once __DIR__ . '/../presentation/njoftimet/NjoftimiController.php';
require_once __DIR__ . '/../presentation/njoftimet/AktivitetiController.php';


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

            // Krijimi i sherbimit M2
            $notaRepository = new NotaRepository($pdo);
            $progresiService = new ProgresiService(
                $notaRepository,
                $nxenesiService
            );

            // Krijimi i controller-it M2
            $progresiController = new ProgresiController(
                $progresiService,
                $authService
            );

            // Regjistrimi i rrugeve M2
            $router->register('POST', '/nota/krijo', function () use ($progresiController) {
                $progresiController->shenoNoten($_POST);
            });

            $router->register('POST', '/nota/korrigjo', function () use ($progresiController) {
                $progresiController->korrigjo($_POST);
            });

            $router->register('GET', '/progresi', function () use ($progresiController) {
                $progresiController->shfaqProgresin($_GET);
            });

            // Krijimi i sherbimit M3 - Njoftimet
            $njoftimiRepository = new NjoftimiRepository($pdo);
            $njoftimiService = new NjoftimiService(
                $njoftimiRepository,
                $nxenesiService,
                $notaRepository
            );

            $progresiService->shtoObserver($njoftimiService);

            // Krijimi i sherbimit M3 - Aktivitetet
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
                'progresiService' => $progresiService,
                'njoftimiService' => $njoftimiService,
                'aktivitetiService' => $aktivitetiService
            ];

        } catch (PDOException $e) {
            die("Gabim ne lidhjen me databazen: " . $e->getMessage());
        }
    }
}
