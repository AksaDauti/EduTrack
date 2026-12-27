<?php

class NjoftimiReport
{
    public int $id;
    public string $titulli;
    public string $permbajtja;
    public string $data;
    public string $statusi;

    public function __construct(array $data)
    {
        $this->id = (int) ($data['id'] ?? 0);
        $this->titulli = $data['titulli'] ?? '';
        $this->permbajtja = $data['permbajtja'] ?? '';
        $this->data = $data['data'] ?? '';
        $this->statusi = $data['statusi'] ?? 'palexuar';
    }
}
