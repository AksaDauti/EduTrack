<?php

interface INxenesiService
{
    public function regjistroNxenes(
        string $emri,
        string $mbiemri,
        string $dataLindjes,
        int $klasaId
    ): int;

    public function transferoNxenes(
        int $nxenesiId,
        int $klasaId
    ): void;

    public function cregjistroNxenes(
        int $nxenesiId
    ): void;

    public function caktoKujdestarin(
        int $klasaId,
        int $kujdestariId
    ): void;

    public function lidhPrindin(
        int $prindiId,
        int $nxenesiId
    ): void;

    public function merrNxenesit(
        int $klasaId
    ): array;

    public function merrPrinderit(
        int $nxenesiId
    ): array;

    public function eshteKujdestari(
        int $kujdestariId,
        int $nxenesiId
    ): bool;

    public function eshtePrindiI(
        int $prindiId,
        int $nxenesiId
    ): bool;
}