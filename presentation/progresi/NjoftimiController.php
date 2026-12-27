<?php
require_once __DIR__ . '/../../business/njoftimet/INjoftimiService.php';

class NjoftimiController
{
    private INjoftimiService $njoftimiService;

    public function __construct(INjoftimiService $njoftimiService)
    {
        $this->njoftimiService = $njoftimiService;
    }

    public function krijoNjoftim(): void
    {
        try {
            $autoriId = (int) $_POST['autori_id'];
            $titulli = trim($_POST['titulli']);
            $permbajtja = trim($_POST['permbajtja']);

            $njoftimiId = $this->njoftimiService->krijoNjoftim(
                $autoriId,
                $titulli,
                $permbajtja
            );

            echo "Njoftimi u krijua me sukses. ID: " . $njoftimiId;

        } catch (Throwable $e) {
            http_response_code(400);
            echo "Gabim: " . $e->getMessage();
        }
    }

    public function shenoSiTeLexuar(): void
    {
        try {
            $njoftimiId = (int) $_POST['njoftimi_id'];
            $prindiId = (int) $_POST['prindi_id'];

            $this->njoftimiService->shenoSiTeLexuar(
                $njoftimiId,
                $prindiId
            );

            echo "Njoftimi u shënua si i lexuar.";

        } catch (Throwable $e) {
            http_response_code(400);
            echo "Gabim: " . $e->getMessage();
        }
    }
}

