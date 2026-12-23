<?php
require_once __DIR__ . '/../startup/Bootstrap.php';

$app = Bootstrap::start();

$router = $app['router'];

$router->register('GET', '/', function () {
    echo "<h1>EduTrack</h1>";
    echo "<p>Platforma për menaxhimin dhe monitorimin e progresit të nxënësve.</p>";
    echo "<p>Projekti është duke u zhvilluar.</p>";
});

$metoda = $_SERVER['REQUEST_METHOD'];
$rruga = $_GET['page'] ?? '/';

$router->dispatch($metoda, $rruga);
?>
