
<?php

interface INjoftimiService
{
    public function publikoAktivitet(
        int $kujdestariId,
        int $klasaId,
        string $tema,
        string $pershkrimi
    ): int;

    public function merrAktivitetet(
        int $klasaId,
        string $data
    ): array;

    public function dergoNjoftim(
        int $autoriId,
        string $titulli,
        string $teksti,
        array $prindiIds
    ): int;

    public function merrNjoftimet(int $prindiId): array;

    public function krijoNjoftim(
        int $autoriId,
        string $titulli,
        string $permbajtja
    ): int;

    public function merrNjoftimSipasId(int $id): ?array;

    public function shenoSiTeLexuar(
        int $njoftimiId,
        int $prindiId
    ): void;
}
