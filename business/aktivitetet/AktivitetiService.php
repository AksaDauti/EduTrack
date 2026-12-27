<?php

class AktivitetiService implements IAktivitetiService
{
    private IAktivitetiRepository $repository;

    public function __construct(IAktivitetiRepository $repository)
    {
        $this->repository = $repository;
    }

    public function krijoAktivitet(
        int $klasaId,
        string $data,
        string $tema,
        string $pershkrimi
    ): int {
        if ($klasaId <= 0 || $tema === '' || $data === '') {
            throw new InvalidArgumentException(
                "Të dhënat e aktivitetit janë të detyrueshme."
            );
        }

        return $this->repository->ruaj([
            'klasa_id' => $klasaId,
            'data' => $data,
            'tema' => $tema,
            'pershkrimi' => $pershkrimi
        ]);
    }

    public function merrAktivitetet(): array
    {
        return $this->repository->merrTeGjitha();
    }

    public function merrAktivitetSipasId(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException("ID jo valide.");
        }

        return $this->repository->gjejSipasId($id);
    }

    public function merrAktivitetetESipasKlases(int $klasaId): array
    {
        if ($klasaId <= 0) {
            throw new InvalidArgumentException("ID e klasës jo valide.");
        }

        return $this->repository->merrSipasKlases($klasaId);
    }
}
