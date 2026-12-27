<?php

interface INjoftimiService
{
    public function krijoNjoftim(
        int $autoriId,
        string $titulli,
        string $permbajtja
    ): int;

    public function merrNjoftimet(): array;

    public function merrNjoftimSipasId(int $id): ?array;
    public function shenoSiTeLexuar(
    int $njoftimiId,
    int $prindiId
): void;
}
