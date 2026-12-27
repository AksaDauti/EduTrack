<?php

require_once __DIR__ . '/INjoftimiService.php';
require_once __DIR__ . '/../progresi/NotaObserver.php';
require_once __DIR__ . '/../../data/progresi/INotaRepository.php';
require_once __DIR__ . '/../../data/njoftimet/INjoftimiRepository.php';
require_once __DIR__ . '/../nxenesit/INxenesiService.php';

class NjoftimiService implements INjoftimiService, NotaObserver
{
    private INjoftimiRepository $repository;
    private INxenesiService $nxenesiService;
    private INotaRepository $notaRepository;

    public function __construct(
        INjoftimiRepository $repository,
        INxenesiService $nxenesiService,
        INotaRepository $notaRepository
    ) {
        $this->repository = $repository;
        $this->nxenesiService = $nxenesiService;
        $this->notaRepository = $notaRepository;
    }

    public function krijoNjoftim(
        int $autoriId,
        string $titulli,
        string $permbajtja
    ): int {
        if ($autoriId <= 0 || trim($titulli) === '' || trim($permbajtja) === '') {
            throw new InvalidArgumentException("Te dhenat e njoftimit jane te pavlefshme.");
        }

        $prinderit = $this->repository->merrTeGjithePrinderit();

        if (empty($prinderit)) {
            throw new InvalidArgumentException("Nuk ka prinder per njoftim.");
        }

        $id = $this->repository->ruaj([
            'autori_id' => $autoriId,
            'titulli' => $titulli,
            'permbajtja' => $permbajtja
        ]);

        $this->repository->lidhMePrinderit($id, $prinderit);

        return $id;
    }

    public function dergoNjoftim(
        int $autoriId,
        string $titulli,
        string $teksti,
        array $prindiIds
    ): int {
        if (
            $autoriId <= 0 ||
            trim($titulli) === '' ||
            trim($teksti) === '' ||
            empty($prindiIds)
        ) {
            throw new InvalidArgumentException("Te dhenat e njoftimit jane te pavlefshme.");
        }

        $id = $this->repository->ruaj([
            'autori_id' => $autoriId,
            'titulli' => $titulli,
            'permbajtja' => $teksti
        ]);

        $prinderit = [];

        foreach ($prindiIds as $prindiId) {
            $prinderit[] = ['id' => (int) $prindiId];
        }

        $this->repository->lidhMePrinderit($id, $prinderit);

        return $id;
    }

    public function merrNjoftimet(): array
    {
        return $this->repository->merrTeGjitha();
    }

    public function merrNjoftimSipasId(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        return $this->repository->gjejSipasId($id);
    }

    public function lidhNjoftiminMePrinderit(
        int $njoftimiId,
        array $prinderit
    ): void {
        if ($njoftimiId <= 0 || empty($prinderit)) {
            throw new InvalidArgumentException("Te dhenat jane te pavlefshme.");
        }

        $this->repository->lidhMePrinderit($njoftimiId, $prinderit);
    }

    public function shenoSiTeLexuar(
        int $njoftimiId,
        int $prindiId
    ): void {
        if ($njoftimiId <= 0 || $prindiId <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        $this->repository->shenoSiTeLexuar($njoftimiId, $prindiId);
    }

    public function onNotaRuajtur(
        int $notaId,
        int $nxenesiId
    ): void {
        try {
            $nota = $this->notaRepository->gjejSipasId($notaId);

            if ($nota === null) {
                return;
            }

            $prinderit = $this->nxenesiService->merrPrinderit($nxenesiId);

            if (empty($prinderit)) {
                return;
            }

            $prindiIds = array_map(
                fn($prindi) => (int) $prindi['id'],
                $prinderit
            );

            $this->dergoNjoftim(
                (int) $nota['kujdestari_id'],
                'Nota e re',
                'Është regjistruar nota ' . $nota['vlera'] .
                ' në lëndën ' . $nota['lenda'] . '.',
                $prindiIds
            );

        } catch (Throwable $e) {
            error_log("Gabim gjatë krijimit të njoftimit automatik: " . $e->getMessage());
        }
    }
}