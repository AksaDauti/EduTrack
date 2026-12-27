<?php

interface IAktivitetiService
{
    public function krijoAktivitet(
        int $klasaId,
        string $data,
        string $tema,
        string $pershkrimi
    ): int;

    public function merrAktivitetet(): array;

    public function merrAktivitetSipasId(int $id): ?array;

    public function merrAktivitetetESipasKlases(int $klasaId): array;
}