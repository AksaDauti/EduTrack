<?php

interface IAktivitetiRepository
{
    public function ruaj(array $aktiviteti): int;

    public function gjejSipasId(int $id): ?array;

    public function merrTeGjitha(): array;

    public function merrSipasKlases(int $klasaId): array;
}
