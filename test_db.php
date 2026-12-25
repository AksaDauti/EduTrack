<?php
require_once __DIR__ . '/startup/Bootstrap.php';

$app = Bootstrap::start();

$nxenesiService = $app['nxenesiService'];
$pdo = $app['pdo'];

try {
    $pdo->beginTransaction();

    echo "<h3>Testimi i modulit M1</h3>";

    // 1. Regjistrimi i nxenesit ne klasen 1
    $nxenesiId = $nxenesiService->regjistroNxenes(
        'Test',
        'M1',
        '2006-01-23',
        1
    );

    echo "1. Regjistrimi i nxenesit: SUKSES (ID: $nxenesiId)<br>";

    // 2. Transferimi nga klasa 1 ne klasen 2
    $nxenesiService->transferoNxenes($nxenesiId, 2);

    echo "2. Transferimi i nxenesit: SUKSES<br>";

    // 3. Caktimi i kujdestarit per klasen 2
    $nxenesiService->caktoKujdestarin(2, 1);

    echo "3. Caktimi i kujdestarit: SUKSES<br>";

    // 4. Kontrollimi i kujdestarit
    if ($nxenesiService->eshteKujdestari(1, $nxenesiId)) {
        echo "4. Kontrollimi i kujdestarit: SUKSES<br>";
    } else {
        echo "4. Kontrollimi i kujdestarit: DESHTOI<br>";
    }

    // 5. Marrja e nxenesve te klases 2
    $nxenesit = $nxenesiService->merrNxenesit(2);

    $uGjet = false;

    foreach ($nxenesit as $nxenesi) {
        if ((int) $nxenesi['id'] === $nxenesiId) {
            $uGjet = true;
            break;
        }
    }

    if ($uGjet) {
        echo "5. Shfaqja e nxenesve te klases: SUKSES<br>";
    } else {
        echo "5. Shfaqja e nxenesve te klases: DESHTOI<br>";
    }

    // 6. Cregjistrimi i nxenesit
    $nxenesiService->cregjistroNxenes($nxenesiId);

    $stmt = $pdo->prepare(
        "SELECT statusi FROM nxenesit WHERE id = :id"
    );

    $stmt->execute(['id' => $nxenesiId]);

    $statusi = $stmt->fetchColumn();

    if ($statusi === 'Çregjistruar') {
        echo "6. Cregjistrimi i nxenesit: SUKSES<br>";
    } else {
        echo "6. Cregjistrimi i nxenesit: DESHTOI<br>";
    }

    // Anulimi i ndryshimeve testuese
    $pdo->rollBack();

    echo "<br><strong>Testimi perfundoi. Ndryshimet testuese u anuluan.</strong>";

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo "<br>Gabim gjate testimit: " . $e->getMessage();
}