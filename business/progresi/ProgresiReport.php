<?php
class ProgresiReport
{
    private array $notat;
    private ?float $mesatarja;
    private string $trendi;

    public function __construct(
        array $notat,
        ?float $mesatarja,
        string $trendi
    ) {
        $this->notat = $notat;
        $this->mesatarja = $mesatarja;
        $this->trendi = $trendi;
    }

    public function getNotat(): array
    {
        return $this->notat;
    }

    public function getMesatarja(): ?float
    {
        return $this->mesatarja;
    }

    public function getTrendi(): string
    {
        return $this->trendi;
    }
}