<?php

require_once __DIR__ . '/data/Database.php';
require_once __DIR__ . '/data/nxenesit/INxenesiRepository.php';
require_once __DIR__ . '/data/nxenesit/NxenesiRepository.php';
require_once __DIR__ . '/business/nxenesit/INxenesiService.php';
require_once __DIR__ . '/business/nxenesit/NxenesiService.php';

require_once __DIR__ . '/data/progresi/INotaRepository.php';
require_once __DIR__ . '/data/progresi/NotaRepository.php';

require_once __DIR__ . '/business/progresi/NotaObserver.php';
require_once __DIR__ . '/business/progresi/IProgresiService.php';
require_once __DIR__ . '/business/progresi/ProgresiReport.php';
require_once __DIR__ . '/business/progresi/ProgresiService.php';

$pdo = Database::getInstance()->getConnection();

$notaRepository = new NotaRepository($pdo);
$nxenesiRepository = new NxenesiRepository($pdo);
$nxenesiService = new NxenesiService($nxenesiRepository);

$progresiService = new ProgresiService(
    $notaRepository,
    $nxenesiService
);

echo "Testimi i M2 filloi!";
$pdo->beginTransaction();

try {

    echo "<br>Filluan testet funksionale...<br>";

    // Testi 1: Regjistrimi i notes valide
    $notaId = $progresiService->regjistroNoten(
        1,
        1,
        "Matematike",
        5
    );

    if ($notaId > 0) {
        echo "TESTI 1 KALUAR: Nota u regjistrua me sukses.<br>";
    }

    // Testi 2: Refuzimi i notes jashte kufijve 1-5
    try {
        $progresiService->regjistroNoten(
            1,
            1,
            "Matematike",
            6
        );

        echo "TESTI 2 DESHTOI.<br>";

    } catch (InvalidArgumentException $e) {
        echo "TESTI 2 KALUAR: Nota jashte kufijve u refuzua.<br>";
    }
    // Testi 3: Refuzimi kur nuk eshte kujdestar
    try {
        $progresiService->regjistroNoten(
            4,
            1,
            "Matematike",
            4
        );

        echo "TESTI 3 DESHTOI.<br>";

    } catch (InvalidArgumentException $e) {
        echo "TESTI 3 KALUAR: Kujdestari i gabuar u refuzua.<br>";
    }
          // Testi 4: Korrigjimi i notes
    $progresiService->korrigjoNoten(
        1,
        $notaId,
        3
    );

    $notaKorrigjuar = $notaRepository->gjejSipasId($notaId);

    if ((int) $notaKorrigjuar['vlera'] === 3) {
        echo "TESTI 4 KALUAR: Nota u korrigjua me sukses.<br>";
    } else {
        echo "TESTI 4 DESHTOI.<br>";
    }
        // Testi 5: Mesatarja dhe trendi

    $notaId2 = $progresiService->regjistroNoten(
        1,
        1,
        "Matematike",
        5
    );

    $mesatarja = $progresiService->llogaritMesataren(1);

    if ($mesatarja === 4.0) {
        echo "TESTI 5A KALUAR: Mesatarja eshte 4.0.<br>";
    } else {
        echo "TESTI 5A DESHTOI: Mesatarja eshte " . $mesatarja . ".<br>";
    }

    $raporti = $progresiService->merrProgresin(5, 1);

    if ($raporti->getTrendi() === "Ne rritje") {
        echo "TESTI 5B KALUAR: Trendi eshte ne rritje.<br>";
    } else {
        echo "TESTI 5B DESHTOI: Trendi eshte " . $raporti->getTrendi() . ".<br>";
    }
        // Testi 6: Kontrollimi i prindit

    try {
        $progresiService->merrProgresin(4, 1);

        echo "TESTI 6 DESHTOI: Prindi i gabuar u lejua.<br>";

    } catch (InvalidArgumentException $e) {
        echo "TESTI 6 KALUAR: Prindi i gabuar u refuzua.<br>";
    }

    try {
        $raportiPrindit = $progresiService->merrProgresin(5, 1);

        echo "TESTI 6 KALUAR: Prindi perkates mund ta shoh progresin.<br>";

    } catch (Throwable $e) {
        echo "TESTI 6 DESHTOI: " . $e->getMessage() . "<br>";
    }
        // Testi 7: Nota ruhet edhe kur deshton Observer

    $observerTestues = new class implements NotaObserver {
        public function onNotaRuajtur(int $notaId, int $nxenesiId): void
        {
            throw new Exception("Deshtim i simuluar i njoftimit.");
        }
    };

    $progresiService->shtoObserver($observerTestues);

    $notaId3 = $progresiService->regjistroNoten(
        1,
        1,
        "Informatike",
        4
    );

    $notaRuajtur = $notaRepository->gjejSipasId($notaId3);

    if ($notaRuajtur !== null && (int) $notaRuajtur['vlera'] === 4) {
        echo "TESTI 7 KALUAR: Nota u ruajt edhe pse njoftimi deshtoi.<br>";
    } else {
        echo "TESTI 7 DESHTOI: Nota nuk u ruajt.<br>";
    }
    } finally {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo "<br>Testet e para perfunduan.";
}