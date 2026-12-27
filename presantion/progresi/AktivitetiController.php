<?php
require_once __DIR__ . '/../../business/aktivitetet/IAktivitetiService.php';

class AktivitetiController
{
    private IAktivitetiService $aktivitetiService;

    public function __construct(IAktivitetiService $aktivitetiService)
    {
        $this->aktivitetiService = $aktivitetiService;
    }

    public function krijoAktivitet(): void
    {
        try {
            $klasaId = (int) $_POST['klasa_id'];
            $data = trim($_POST['data']);
            $tema = trim($_POST['tema']);
            $pershkrimi = trim($_POST['pershkrimi']);

            $aktivitetiId = $this->aktivitetiService->krijoAktivitet(
                $klasaId,
                $data,
                $tema,
                $pershkrimi
            );

            echo "Aktiviteti u krijua me sukses. ID: " . $aktivitetiId;

        } catch (Throwable $e) {
            http_response_code(400);
            echo "Gabim: " . $e->getMessage();
        }
    }
}