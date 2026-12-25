<?php
interface INxenesiRepository
{
    public function ruaj(array $nxenesi): int;

    public function gjejSipasId(int $id): ?array;

    public function gjejSipasKlases(int $klasaId): array;

    public function numeroNeKlase(int $klasaId): int;

    public function perditesoKlasen(
        int $id,
        int $klasaId
    ): void;

    public function perditesoStatusin(
        int $id,
        string $statusi
    ): void;

    public function ruajKujdestarin(
        int $klasaId,
        int $kujdestariId
    ): void;

    public function lidhPrindin(
        int $prindiId,
        int $nxenesiId
    ): void;

    public function gjejPrinderit(int $nxenesiId): array;

    public function gjejKujdestarin(int $nxenesiId): ?int;
}