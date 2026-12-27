<?php
require_once __DIR__ . '/../BaseController.php';
require_once __DIR__ . '/../../startup/AuthService.php';
require_once __DIR__ . '/../../business/nxenesit/INxenesiService.php';

class NxenesiController extends BaseController
{
    private INxenesiService $nxenesiService;

    public function __construct(
        INxenesiService $nxenesiService,
        AuthService $auth
    ) {
        parent::__construct($auth);
        $this->nxenesiService = $nxenesiService;
    }

    public function regjistro(array $req): void
    {
        $this->kerkoRolin('Drejtor');

        try {
            $id = $this->nxenesiService->regjistroNxenes(
                trim($req['emri']),
                trim($req['mbiemri']),
                $req['data_lindjes'],
                (int) $req['klasa_id']
            );

            $this->json([
                'mesazhi' => 'Nxenesi u regjistrua me sukses.',
                'nxenesi_id' => $id
            ]);
        } catch (Throwable $e) {
            $this->json(['gabim' => $e->getMessage()], 400);
        }
    }

    public function transfero(array $req): void
    {
        $this->kerkoRolin('Drejtor');

        try {
            $this->nxenesiService->transferoNxenes(
                (int) $req['nxenesi_id'],
                (int) $req['klasa_id']
            );

            $this->json([
                'mesazhi' => 'Nxenesi u transferua me sukses.'
            ]);
        } catch (Throwable $e) {
            $this->json(['gabim' => $e->getMessage()], 400);
        }
    }

    public function cregjistro(array $req): void
    {
        $this->kerkoRolin('Drejtor');

        try {
            $this->nxenesiService->cregjistroNxenes(
                (int) $req['nxenesi_id']
            );

            $this->json([
                'mesazhi' => 'Nxenesi u cregjistrua me sukses.'
            ]);
        } catch (Throwable $e) {
            $this->json(['gabim' => $e->getMessage()], 400);
        }
    }

    public function caktoKujdestarin(array $req): void
    {
        $this->kerkoRolin('Drejtor');

        try {
            $this->nxenesiService->caktoKujdestarin(
                (int) $req['klasa_id'],
                (int) $req['kujdestari_id']
            );

            $this->json([
                'mesazhi' => 'Kujdestari u caktua me sukses.'
            ]);
        } catch (Throwable $e) {
            $this->json(['gabim' => $e->getMessage()], 400);
        }
    }

    public function lidhPrindin(array $req): void
    {
        $this->kerkoRolin('Drejtor');

        try {
            $this->nxenesiService->lidhPrindin(
                (int) $req['prindi_id'],
                (int) $req['nxenesi_id']
            );

            $this->json([
                'mesazhi' => 'Prindi u lidh me nxenesin me sukses.'
            ]);
        } catch (Throwable $e) {
            $this->json(['gabim' => $e->getMessage()], 400);
        }
    }

    public function listo(array $req): void
    {
        if (!$this->auth->eshteKycur()) {
            http_response_code(403);
            exit('Duhet te kyçeni per te vazhduar.');
        }

        $roli = $this->auth->roliAktual() ?? '';

        if (strcasecmp($roli, 'mesimdhenes') !== 0 &&
            strcasecmp($roli, 'Kujdestar') !== 0 &&
            strcasecmp($roli, 'Drejtor') !== 0) {
            http_response_code(403);
            exit('Nuk keni autorizim per kete veprim.');
        }

        try {
            $raportet = $this->nxenesiService->merrNxenesit(
                (int) $req['klasa_id']
            );

            $nxenesit = [];

            foreach ($raportet as $raporti) {
                $nxenesit[] = [
                    'id' => $raporti->id,
                    'emri' => $raporti->emri,
                    'mbiemri' => $raporti->mbiemri,
                    'klasa' => $raporti->klasa
                ];
            }

            $this->json(['nxenesit' => $nxenesit]);
        } catch (Throwable $e) {
            $this->json(['gabim' => $e->getMessage()], 400);
        }
    }
}