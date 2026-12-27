
<?php

require_once __DIR__ . '/../data/Database.php';
require_once __DIR__ . '/AuthService.php';
require_once __DIR__ . '/Router.php';

// Base Controller
require_once __DIR__ . '/../presentation/BaseController.php';

// M1 - Nxenesit dhe klasat
require_once __DIR__ . '/../data/nxenesit/INxenesiRepository.php';
require_once __DIR__ . '/../data/nxenesit/NxenesiRepository.php';
require_once __DIR__ . '/../business/nxenesit/INxenesiService.php';
require_once __DIR__ . '/../business/nxenesit/NxenesiService.php';
require_once __DIR__ . '/../presentation/nxenesit/NxenesiController.php';

// M2 - Progresi dhe notat
require_once __DIR__ . '/../data/progresi/INotaRepository.php';
require_once __DIR__ . '/../data/progresi/NotaRepository.php';
require_once __DIR__ . '/../business/progresi/NotaObserver.php';
require_once __DIR__ . '/../business/progresi/ProgresiReport.php';
require_once __DIR__ . '/../business/progresi/IProgresiService.php';
require_once __DIR__ . '/../business/progresi/ProgresiService.php';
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

            // Krijimi i Controller-it M1
            $nxenesiController = new NxenesiController(
                $nxenesiService,
                $authService
            );

            // Regjistrimi i rrugeve M1
            $router->register('POST', '/nxenes/regjistro', function () use ($nxenesiController) {
                $nxenesiController->regjistro($_POST);
            });

            $router->register('POST', '/nxenes/transfero', function () use ($nxenesiController) {
                $nxenesiController->transfero($_POST);
            });

            $router->register('POST', '/nxenes/cregjistro', function () use ($nxenesiController) {
                $nxenesiController->cregjistro($_POST);
            });

            $router->register('POST', '/nxenes/cakto-kujdestarin', function () use ($nxenesiController) {
                $nxenesiController->caktoKujdestarin($_POST);
            });

            $router->register('POST', '/nxenes/lidh-prindin', function () use ($nxenesiController) {
                $nxenesiController->lidhPrindin($_POST);
            });

            $router->register('GET', '/nxenes/listo', function () use ($nxenesiController) {
                $nxenesiController->listo($_GET);
            });

            // Krijimi i sherbimit M2
            $notaRepository = new NotaRepository($pdo);
            $progresiService = new ProgresiService(
                $notaRepository,
                $nxenesiService
            );

            // Krijimi i Controller-it M2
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

            // Krijimi i Controller-it M3
$njoftimiController = new NjoftimiController($njoftimiService);

// Regjistrimi i rrugeve M3
$router->register('POST', '/aktivitet/krijo', function () use ($njoftimiController) {
    $njoftimiController->publikoAktivitet($_POST);
});

$router->register('GET', '/aktivitet', function () use ($njoftimiController) {
    $njoftimiController->shfaqAktivitetet($_GET);
});

$router->register('POST', '/njoftim/dergo', function () use ($njoftimiController) {
    $njoftimiController->dergo($_POST);
});

$router->register('GET', '/njoftim', function () use ($njoftimiController) {
    $njoftimiController->listo();
});

$router->register('POST', '/njoftim/lexo', function () use ($njoftimiController) {
    $njoftimiController->lexo($_POST);
});


            return [
                'pdo' => $pdo,
                'authService' => $authService,
                'router' => $router,
                'nxenesiService' => $nxenesiService,
                'nxenesiController' => $nxenesiController,
                'progresiService' => $progresiService,
                'njoftimiService' => $njoftimiService,
                'aktivitetiService' => $aktivitetiService
            ];

        } catch (PDOException $e) {
            die("Gabim ne lidhjen me databazen: " . $e->getMessage());
        }
    }
}
