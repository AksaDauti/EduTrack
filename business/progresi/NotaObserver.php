<?php
interface NotaObserver
{
    public function onNotaRuajtur(int $notaId, int $nxenesiId): void;
}