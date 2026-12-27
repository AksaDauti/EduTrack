
<?php

require_once __DIR__ . '/../../business/njoftimet/INjoftimiService.php';

class NjoftimiController
{
    private INjoftimiService $njoftimiService;

    public function __construct(INjoftimiService $njoftimiService)
    {
        $this->njoftimiService = $njoftimiService;
    }

    private function perdoruesiAktual(): array
    {
        return $_SESSION['user'] ?? [];
    }

    private function kerkoRolin(array $rolet): array
    {
        $user = $this->perdoruesiAktual();

        if (empty($user)) {
            http_response_code(401);
            throw new RuntimeException("Duhet te kyqeni fillimisht.");
        }

        $roli = strtolower($user['roli'] ?? '');

        if ($roli === 'mesimdhenes') {
            $roli = 'kujdestar';
        }

        $rolet = array_map('strtolower', $rolet);

        if (!in_array($roli, $rolet, true)) {
            http_response_code(403);
            throw new RuntimeException("Nuk keni autorizim per kete veprim.");
        }

        return $user;
    }

    private function pergjigju(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }

    public function publikoAktivitet($req = null): void
    {
        try {
            $user = $this->kerkoRolin(['kujdestar']);
            $data = is_array($req) ? $req : $_POST;

            $id = $this->njoftimiService->publikoAktivitet(
                (int) $user['id'],
                (int) ($data['klasa_id'] ?? 0),
                trim($data['tema'] ?? ''),
                trim($data['pershkrimi'] ?? '')
            );

            $this->pergjigju([
                'sukses' => true,
                'mesazhi' => 'Aktiviteti u publikua me sukses.',
                'id' => $id
            ]);
        } catch (Throwable $e) {
            $status = http_response_code();
            $this->pergjigju(
                ['gabim' => $e->getMessage()],
                $status >= 400 ? $status : 400
            );
        }
    }

    public function shfaqAktivitetet($req = null): void
    {
        try {
            if (empty($this->perdoruesiAktual())) {
                http_response_code(401);
                throw new RuntimeException("Duhet te kyqeni fillimisht.");
            }

            $data = is_array($req) ? $req : $_GET;

            $aktivitetet = $this->njoftimiService->merrAktivitetet(
                (int) ($data['klasa_id'] ?? 0),
                $data['data'] ?? date('Y-m-d')
            );

            $this->pergjigju(['aktivitetet' => $aktivitetet]);
        } catch (Throwable $e) {
            $status = http_response_code();
            $this->pergjigju(
                ['gabim' => $e->getMessage()],
                $status >= 400 ? $status : 400
            );
        }
    }

    public function dergo($req = null): void
    {
        try {
            $user = $this->kerkoRolin(['kujdestar', 'drejtor']);
            $data = is_array($req) ? $req : $_POST;

            $id = $this->njoftimiService->dergoNjoftim(
                (int) $user['id'],
                trim($data['titulli'] ?? ''),
                trim($data['teksti'] ?? ''),
                $data['prindi_ids'] ?? []
            );

            $this->pergjigju([
                'sukses' => true,
                'mesazhi' => 'Njoftimi u dergua me sukses.',
                'id' => $id
            ]);
        } catch (Throwable $e) {
            $status = http_response_code();
            $this->pergjigju(
                ['gabim' => $e->getMessage()],
                $status >= 400 ? $status : 400
            );
        }
    }

    public function listo($req = null): void
    {
        try {
            $user = $this->kerkoRolin(['prind']);

            $njoftimet = $this->njoftimiService->merrNjoftimet(
                (int) $user['id']
            );

            $this->pergjigju(['njoftimet' => $njoftimet]);
        } catch (Throwable $e) {
            $status = http_response_code();
            $this->pergjigju(
                ['gabim' => $e->getMessage()],
                $status >= 400 ? $status : 400
            );
        }
    }

    public function lexo($req = null): void
    {
        try {
            $user = $this->kerkoRolin(['prind']);
            $data = is_array($req) ? $req : $_POST;

            $this->njoftimiService->shenoSiTeLexuar(
                (int) ($data['njoftim_id'] ?? 0),
                (int) $user['id']
            );

            $this->pergjigju([
                'sukses' => true,
                'mesazhi' => 'Njoftimi u shenua si i lexuar.'
            ]);
        } catch (Throwable $e) {
            $status = http_response_code();
            $this->pergjigju(
                ['gabim' => $e->getMessage()],
                $status >= 400 ? $status : 400
            );
        }
    }
}
