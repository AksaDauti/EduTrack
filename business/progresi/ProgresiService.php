<?php
require_once __DIR__ . '/IProgresiService.php';
require_once __DIR__ . '/NotaObserver.php';
require_once __DIR__ . '/ProgresiReport.php';
require_once __DIR__ . '/../../data/progresi/INotaRepository.php';
require_once __DIR__ . '/../nxenesit/INxenesiService.php';

class ProgresiService implements IProgresiService
{
    private INotaRepository $notaRepository;
    private INxenesiService $nxenesiService;
    private array $observers = [];

    public function __construct(
        INotaRepository $notaRepository,
        INxenesiService $nxenesiService
    ) {
        $this->notaRepository = $notaRepository;
        $this->nxenesiService = $nxenesiService;
    }

    public function regjistroNoten(
        int $kujdestariId,
        int $nxenesiId,
        string $lenda,
        int $vlera
    ): int {
        if ($kujdestariId <= 0 || $nxenesiId <= 0) {
            throw new InvalidArgumentException("ID nuk eshte valide.");
        }

        if (!$this->nxenesiService->eshteKujdestari($kujdestariId, $nxenesiId)) {
            throw new InvalidArgumentException("Ky perdorues nuk eshte kujdestari i nxenesit.");
        }

        if ($vlera < 1 || $vlera > 5) {
            throw new InvalidArgumentException("Nota duhet te jete nga 1 deri ne 5.");
        }

        if (trim($lenda) === '') {
            throw new InvalidArgumentException("Lenda nuk mund te jete bosh.");
        }

        $notaId = $this->notaRepository->ruaj([
            'nxenesi_id' => $nxenesiId,
            'kujdestari_id' => $kujdestariId,
            'lenda' => $lenda,
            'vlera' => $vlera
        ]);

        $this->njoftoObservers($notaId, $nxenesiId);

        return $notaId;
    }

    public function korrigjoNoten(
        int $kujdestariId,
        int $notaId,
        int $vlera
    ): void {
        if ($kujdestariId <= 0 || $notaId <= 0) {
            throw new InvalidArgumentException("ID nuk eshte valide.");
        }

        if ($vlera < 1 || $vlera > 5) {
            throw new InvalidArgumentException("Nota duhet te jete nga 1 deri ne 5.");
        }

        $nota = $this->notaRepository->gjejSipasId($notaId);

        if ($nota === null) {
            throw new InvalidArgumentException("Nota nuk u gjet.");
        }

        $nxenesiId = (int) $nota['nxenesi_id'];

        if (!$this->nxenesiService->eshteKujdestari($kujdestariId, $nxenesiId)) {
            throw new InvalidArgumentException("Ky perdorues nuk eshte kujdestari i nxenesit.");
        }

        $this->notaRepository->perditeso($notaId, $vlera);

        $this->njoftoObservers($notaId, $nxenesiId);
    }

    public function merrProgresin(
        int $prindiId,
        int $nxenesiId
    ): ProgresiReport {
        if ($prindiId <= 0 || $nxenesiId <= 0) {
            throw new InvalidArgumentException("ID nuk eshte valide.");
        }

        if (!$this->nxenesiService->eshtePrindiI($prindiId, $nxenesiId)) {
            throw new InvalidArgumentException("Ky prind nuk eshte i lidhur me nxenesin.");
        }

        $notat = $this->notaRepository->gjejSipasNxenesit($nxenesiId);
        $mesatarja = $this->llogaritMesataren($nxenesiId);

        $trendi = "Nuk ka te dhena te mjaftueshme.";

        if (count($notat) >= 2) {
            $ePara = (int) $notat[count($notat) - 1]['vlera'];
            $eFundit = (int) $notat[0]['vlera'];

            if ($eFundit > $ePara) {
                $trendi = "Ne rritje";
            } elseif ($eFundit < $ePara) {
                $trendi = "Ne renie";
            } else {
                $trendi = "I pandryshuar";
            }
        }

        return new ProgresiReport($notat, $mesatarja, $trendi);
    }

    public function llogaritMesataren(int $nxenesiId): ?float
    {
        if ($nxenesiId <= 0) {
            throw new InvalidArgumentException("ID e nxenesit nuk eshte valide.");
        }

        $notat = $this->notaRepository->gjejSipasNxenesit($nxenesiId);

        if (count($notat) === 0) {
            return null;
        }

        $shuma = 0;

        foreach ($notat as $nota) {
            $shuma += (int) $nota['vlera'];
        }

        return $shuma / count($notat);
    }

    public function shtoObserver(NotaObserver $o): void
    {
        if ($o === null) {
            throw new InvalidArgumentException("Observer nuk mund te jete null.");
        }

        $this->observers[] = $o;
    }

    private function njoftoObservers(int $notaId, int $nxenesiId): void
{
    foreach ($this->observers as $observer) {
        try {
            $observer->onNotaRuajtur($notaId, $nxenesiId);
        } catch (Throwable $e) {
            echo "<pre>Gabim në Observer: "
                . htmlspecialchars($e->getMessage())
                . "</pre>";
        }
    }
}

}