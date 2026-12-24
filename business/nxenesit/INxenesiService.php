<?php
interface INxenesiService
{
    public function eshteKujdestari(
        int $kujdestariId,
        int $nxenesiId
    ): bool;

    public function eshtePrindiI(
        int $prindiId,
        int $nxenesiId
    ): bool;
}