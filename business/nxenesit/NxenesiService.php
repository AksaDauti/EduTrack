<?php
require_once __DIR__ . '/INxenesiService.php';
require_once __DIR__ . '/../../data/nxenesit/INxenesiRepository.php';
require_once __DIR__ . '/NxenesiReport.php';

class NxenesiService implements INxenesiService
{
    private INxenesiRepository $repository;

    public function __construct(INxenesiRepository $repository)
    {
        $this->repository = $repository;
    }

    public function regjistroNxenes(
        string $emri,
        string $mbiemri,
        string $dataLindjes,
        int $klasaId
    ): int {
        if (
            trim($emri) === '' ||
            trim($mbiemri) === '' ||
            trim($dataLindjes) === '' ||
            $klasaId <= 0
        ) {
            throw new InvalidArgumentException(
                "Te dhenat e nxenesit jane te paplota."
            );
        }

        $numriAktual = $this->repository->numeroNeKlase($klasaId);

        if ($numriAktual >= 30) {
            throw new InvalidArgumentException(
                "Klasa ka arritur kapacitetin maksimal prej 30 nxenesve."
            );
        }

        return $this->repository->ruaj([
            'emri' => $emri,
            'mbiemri' => $mbiemri,
            'data_lindjes' => $dataLindjes,
            'klasa_id' => $klasaId,
            'statusi' => 'Aktiv'
        ]);
    }

    public function transferoNxenes(
        int $nxenesiId,
        int $klasaId
    ): void {
        $nxenesi = $this->repository->gjejSipasId($nxenesiId);

        if (
            $nxenesiId <= 0 ||
            $klasaId <= 0 ||
            $nxenesi === null ||
            $nxenesi['statusi'] !== 'Aktiv'
        ) {
            throw new InvalidArgumentException(
                "Nxenesi nuk eshte aktiv ose ID jo valide."
            );
        }

        if ($this->repository->numeroNeKlase($klasaId) >= 30) {
            throw new InvalidArgumentException(
                "Klasa e re eshte e mbushur."
            );
        }

        $this->repository->perditesoKlasen($nxenesiId, $klasaId);
    }

    public function cregjistroNxenes(int $nxenesiId): void
    {
        $nxenesi = $this->repository->gjejSipasId($nxenesiId);

        if (
            $nxenesiId <= 0 ||
            $nxenesi === null ||
            $nxenesi['statusi'] !== 'Aktiv'
        ) {
            throw new InvalidArgumentException(
                "Nxenesi nuk eshte aktiv."
            );
        }

        $this->repository->perditesoStatusin(
            $nxenesiId,
            'Çregjistruar'
        );
    }

    public function caktoKujdestarin(
        int $klasaId,
        int $kujdestariId
    ): void {
        if ($klasaId <= 0 || $kujdestariId <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        $this->repository->ruajKujdestarin(
            $klasaId,
            $kujdestariId
        );
    }

    public function lidhPrindin(
        int $prindiId,
        int $nxenesiId
    ): void {
        if (
            $prindiId <= 0 ||
            $nxenesiId <= 0 ||
            $this->repository->gjejSipasId($nxenesiId) === null
        ) {
            throw new InvalidArgumentException(
                "Nxenesi nuk ekziston ose ID jo valide."
            );
        }

        if ($this->eshtePrindiI($prindiId, $nxenesiId)) {
            throw new InvalidArgumentException(
                "Prindi eshte i lidhur tashme."
            );
        }

        $this->repository->lidhPrindin($prindiId, $nxenesiId);
    }

    public function merrNxenesit(int $klasaId): array
    {
        $this->repository->numeroNeKlase($klasaId);

        $nxenesit = $this->repository->gjejSipasKlases($klasaId);

        $raportet = [];

        foreach ($nxenesit as $nxenesi) {
            $raportet[] = new NxenesiReport(
                (int) $nxenesi['id'],
                $nxenesi['emri'],
                $nxenesi['mbiemri'],
                $nxenesi['klasa']
            );
        }

        return $raportet;
    }

    public function merrPrinderit(int $nxenesiId): array
    {
        if ($this->repository->gjejSipasId($nxenesiId) === null) {
            throw new InvalidArgumentException(
                "Nxenesi nuk ekziston."
            );
        }

        return $this->repository->gjejPrinderit($nxenesiId);
    }

    public function eshteKujdestari(
        int $kujdestariId,
        int $nxenesiId
    ): bool {
        if ($kujdestariId <= 0 || $nxenesiId <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        return $this->repository->gjejKujdestarin($nxenesiId)
            === $kujdestariId;
    }

    public function eshtePrindiI(
        int $prindiId,
        int $nxenesiId
    ): bool {
        if ($prindiId <= 0 || $nxenesiId <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        foreach ($this->repository->gjejPrinderit($nxenesiId) as $prindi) {
            if ((int) $prindi['id'] === $prindiId) {
                return true;
            }
        }

        return false;
    }
}