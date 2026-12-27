<?php
require_once __DIR__ . '/../BaseController.php';
require_once __DIR__ . '/../../startup/AuthService.php';
require_once __DIR__ . '/../../business/progresi/IProgresiService.php';

class ProgresiController extends BaseController
{
    private IProgresiService $progresiService;

    public function __construct(
        IProgresiService $progresiService,
        AuthService $auth
    ) {
        parent::__construct($auth);
        $this->progresiService = $progresiService;
    }

    public function shenoNoten(array $req): void
    {
        $this->kerkoRolin('Kujdestar');

        try {
            $kujdestariId = (int) $this->auth->perdoruesiAktual()['id'];
            $nxenesiId = (int) $req['nxenesi_id'];
            $lenda = trim($req['lenda']);
            $vlera = (int) $req['vlera'];

            $notaId = $this->progresiService->regjistroNoten(
                $kujdestariId,
                $nxenesiId,
                $lenda,
                $vlera
            );

            $this->json([
                'mesazhi' => 'Nota u regjistrua me sukses.',
                'nota_id' => $notaId
            ]);

        } catch (Throwable $e) {
            $this->json(['gabim' => $e->getMessage()], 400);
        }
    }

    public function korrigjo(array $req): void
    {
        $this->kerkoRolin('Kujdestar');

        try {
            $kujdestariId = (int) $this->auth->perdoruesiAktual()['id'];
            $notaId = (int) $req['nota_id'];
            $vlera = (int) $req['vlera'];

            $this->progresiService->korrigjoNoten(
                $kujdestariId,
                $notaId,
                $vlera
            );

            $this->json([
                'mesazhi' => 'Nota u korrigjua me sukses.'
            ]);

        } catch (Throwable $e) {
            $this->json(['gabim' => $e->getMessage()], 400);
        }
    }

    public function shfaqProgresin(array $req): void
    {
        $this->kerkoRolin('Prind');

        try {
            $prindiId = (int) $this->auth->perdoruesiAktual()['id'];
            $nxenesiId = (int) $req['nxenesi_id'];

            $raporti = $this->progresiService->merrProgresin(
                $prindiId,
                $nxenesiId
            );

            $this->json([
                'notat' => $raporti->getNotat(),
                'mesatarja' => $raporti->getMesatarja(),
                'trendi' => $raporti->getTrendi()
            ]);

        } catch (Throwable $e) {
            $this->json(['gabim' => $e->getMessage()], 400);
        }
    }
}