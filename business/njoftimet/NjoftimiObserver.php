<?php

require_once __DIR__ . '/../progresi/NotaObserver.php';
require_once __DIR__ . '/INjoftimiService.php';
require_once __DIR__ . '/../nxenesit/INxenesiService.php';

class NjoftimiObserver implements NotaObserver
{
    private INjoftimiService $njoftimiService;
    private INxenesiService $nxenesiService;
    private int $autoriId;

    public function __construct(
        INjoftimiService $njoftimiService,
        INxenesiService $nxenesiService,
        int $autoriId
    ) {
        $this->njoftimiService = $njoftimiService;
        $this->nxenesiService = $nxenesiService;
        $this->autoriId = $autoriId;
    }

    public function onNotaRuajtur(int $notaId, int $nxenesiId): void
    {
        $prinderit = $this->nxenesiService->merrPrinderit($nxenesiId);

        if (empty($prinderit)) {
            return;
        }

        $njoftimiId = $this->njoftimiService->krijoNjoftim(
            $this->autoriId,
            "Nota e re është regjistruar",
            "Është regjistruar ose përditësuar një notë për fëmijën tuaj."
        );

        $this->njoftimiService->lidhNjoftiminMePrinderit(
            $njoftimiId,
            $prinderit
        );
    }
}
