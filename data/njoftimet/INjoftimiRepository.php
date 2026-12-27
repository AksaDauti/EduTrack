<?php

interface INjoftimiRepository
{
    public function ruaj(array $njoftimi): int;

    public function gjejSipasId(int $id): ?array;

    public function merrTeGjitha(): array;

    public function lidhMePrinderit(int $njoftimiId, array $prinderit): void;
}
