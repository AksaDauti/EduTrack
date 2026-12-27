<?php
require_once __DIR__ . '/../../business/progresi/IProgresiService.php';

class ProgresiController
{
    private IProgresiService $progresiService;

    public function __construct(IProgresiService $progresiService)
    {
        $this->progresiService = $progresiService;
    }

    public function regjistroNoten(): void
    {
        try {
            $kujdestariId = (int) $_POST['kujdestari_id'];
            $nxenesiId = (int) $_POST['nxenesi_id'];
            $lenda = trim($_POST['lenda']);
            $vlera = (int) $_POST['vlera'];

            $notaId = $this->progresiService->regjistroNoten(
                $kujdestariId,
                $nxenesiId,
                $lenda,
                $vlera
            );

            echo "Nota u regjistrua me sukses. ID: " . $notaId;

        } catch (Throwable $e) {
            http_response_code(400);
            echo "Gabim: " . $e->getMessage();
        }
    }

    public function korrigjoNoten(): void
    {
        try {
            $kujdestariId = (int) $_POST['kujdestari_id'];
            $notaId = (int) $_POST['nota_id'];
            $vlera = (int) $_POST['vlera'];

            $this->progresiService->korrigjoNoten(
                $kujdestariId,
                $notaId,
                $vlera
            );

            echo "Nota u korrigjua me sukses.";

        } catch (Throwable $e) {
            http_response_code(400);
            echo "Gabim: " . $e->getMessage();
        }
    }
}