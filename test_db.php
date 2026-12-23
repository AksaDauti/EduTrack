<?php
require_once __DIR__ . '/startup/Bootstrap.php';

$app = Bootstrap::start();

$pdo = $app['pdo'];

echo "Lidhja me databazen u realizua me sukses!";