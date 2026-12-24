<?php

interface IProgresiService
{
    public function regjistroNoten(
        int $kujdestariId,
        int $nxenesiId,
        string $lenda,
        int $vlera
    ): int;

    public function korrigjoNoten(
        int $kujdestariId,
        int $notaId,
        int $vlera
    ): void;

    public function merrProgresin(
        int $prindiId,
        int $nxenesiId
    ): ProgresiReport;

    public function llogaritMesataren(int $nxenesiId): ?float;

    public function shtoObserver(NotaObserver $o): void;
}