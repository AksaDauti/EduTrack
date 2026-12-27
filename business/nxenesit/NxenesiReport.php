<?php
class NxenesiReport
{
    public int $id;
    public string $emri;
    public string $mbiemri;
    public string $klasa;

    public function __construct(
        int $id,
        string $emri,
        string $mbiemri,
        string $klasa
    ) {
        $this->id = $id;
        $this->emri = $emri;
        $this->mbiemri = $mbiemri;
        $this->klasa = $klasa;
    }
}