
<?php

require_once __DIR__ . '/INjoftimiService.php';
require_once __DIR__ . '/NjoftimiReport.php';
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

    public function publikoAktivitet(
        int $kujdestariId,
        int $klasaId,
        string $tema,
        string $pershkrimi
    ): int {
        if (
            $kujdestariId <= 0 ||
            $klasaId <= 0 ||
            trim($tema) === ''
        ) {
            throw new InvalidArgumentException(
                "Te dhenat e aktivitetit jane te pavlefshme."
            );
        }

        return $this->repository->ruajAktivitet([
            'klasa_id' => $klasaId,
            'tema' => trim($tema),
            'pershkrimi' => trim($pershkrimi)
        ]);
    }

    public function merrAktivitetet(
        int $klasaId,
        string $data
    ): array {
        if ($klasaId <= 0 || trim($data) === '') {
            throw new InvalidArgumentException(
                "Klasa ose data nuk jane valide."
            );
        }

        return $this->repository->merrAktivitetet(
            $klasaId,
            $data
        );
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
            trim($teksti) === ''
        ) {
            throw new InvalidArgumentException(
                "Te dhenat e njoftimit jane te pavlefshme."
            );
        }

        $prindiIds = array_values(array_unique(array_filter(
            array_map('intval', $prindiIds),
            fn($id) => $id > 0
        )));

        if (empty($prindiIds)) {
            throw new InvalidArgumentException(
                "Nuk ka prinder valide per njoftim."
            );
        }

        $prinderit = array_map(
            fn($id) => ['id' => $id],
            $prindiIds
        );

        $id = $this->repository->ruaj([
            'autori_id' => $autoriId,
            'titulli' => trim($titulli),
            'permbajtja' => trim($teksti)
        ]);

        $this->repository->lidhMePrinderit(
            $id,
            $prinderit
        );

        return $id;
    }

    public function merrNjoftimet(int $prindiId): array
    {
        if ($prindiId <= 0) {
            throw new InvalidArgumentException(
                "ID e prindit nuk eshte valide."
            );
        }

        $njoftimet = $this->repository->merrPerPrind(
            $prindiId
        );

        return array_map(
            fn($njoftim) => new NjoftimiReport($njoftim),
            $njoftimet
        );
    }

    public function krijoNjoftim(
        int $autoriId,
        string $titulli,
        string $permbajtja
    ): int {
        $prinderit = $this->repository->merrTeGjithePrinderit();

        $prindiIds = array_map(
            fn($prindi) => (int) $prindi['id'],
            $prinderit
        );

        return $this->dergoNjoftim(
            $autoriId,
            $titulli,
            $permbajtja,
            $prindiIds
        );
    }

    public function merrNjoftimSipasId(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException(
                "ID jo valide."
            );
        }

        return $this->repository->gjejSipasId($id);
    }

    public function shenoSiTeLexuar(
        int $njoftimiId,
        int $prindiId
    ): void {
        if ($njoftimiId <= 0 || $prindiId <= 0) {
            throw new InvalidArgumentException(
                "ID jo valide."
            );
        }

        $this->repository->shenoSiTeLexuar(
            $njoftimiId,
            $prindiId
        );
    }

    public function onNotaRuajtur(
        int $notaId,
        int $nxenesiId
    ): void {
        try {
            $nota = $this->notaRepository->gjejSipasId(
                $notaId
            );

            if ($nota === null) {
                return;
            }

            $prinderit = $this->nxenesiService->merrPrinderit(
                $nxenesiId
            );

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
                'Eshte regjistruar nota ' . $nota['vlera'] .
                ' ne lenden ' . $nota['lenda'] . '.',
                $prindiIds
            );

        } catch (Throwable $e) {
            error_log(
                "Gabim gjate krijimit te njoftimit automatik: " .
                $e->getMessage()
            );
        }
    }
}
