<?php
require_once __DIR__ . '/startup/Bootstrap.php';

try {
    $app = Bootstrap::start();

    $njoftimiService = $app['njoftimiService'];

    $id = $njoftimiService->krijoNjoftim(
        1,
        'Testimi i njoftimit',
        'Ky eshte nje njoftim testues per prinderit.'
    );

    echo "TESTI KALUAR! Njoftimi u krijua me ID: " . $id;

} catch (Throwable $e) {
    echo "TESTI DESHTOI: " . $e->getMessage();
}