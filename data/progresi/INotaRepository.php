<?php
interface INotaRepository
{
    public function ruaj(array $nota): int;

    public function perditeso(int $id, int $vlera): void;

    public function gjejSipasId(int $id): ?array;

    public function gjejSipasNxenesit(int $nxenesiId): array;
}