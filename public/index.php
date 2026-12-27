<?php
require_once __DIR__ . '/../startup/Bootstrap.php';

$app = Bootstrap::start();
$router = $app['router'];

$router->register('GET', '/', function () use ($app) {
    $aktivitetet = $app['aktivitetiService']->merrAktivitetet();
    $njoftimet = $app['njoftimiService']->merrNjoftimet();

    echo "<h1>EduTrack</h1>";
    echo "<p>Menaxhimi dhe monitorimi i progresit të nxënësve</p>";

    echo "<h2>Aktivitetet dhe Njoftimet</h2>";

    echo "<h3>Regjistro notë</h3>";
    echo '<form method="POST" action="?page=/nota/krijo">';
    echo '<input type="number" name="nxenesi_id" value="1" required>';
    echo '<input type="text" name="lenda" placeholder="Lënda" required>';
    echo '<input type="number" name="vlera" min="1" max="5" placeholder="Nota (1-5)" required>';
    echo '<button type="submit">Regjistro notën</button>';
    echo '</form>';

    echo "<h3>Korrigjo notën</h3>";
    echo '<form method="POST" action="?page=/nota/korrigjo">';
    echo '<input type="number" name="nota_id" value="1" required>';
    echo '<input type="number" name="vlera" min="1" max="5" value="4" required>';
    echo '<button type="submit">Korrigjo notën</button>';
    echo '</form>';

    echo "<h3>Publiko aktivitet</h3>";
    echo '<form method="POST" action="?page=/aktivitet/krijo">';
    echo '<input type="number" name="klasa_id" placeholder="ID e klasës" required>';
    echo '<input type="date" name="data" required>';
    echo '<input type="text" name="tema" placeholder="Tema" required>';
    echo '<textarea name="pershkrimi" placeholder="Përshkrimi"></textarea>';
    echo '<button type="submit">Publiko aktivitetin</button>';
    echo '</form>';

    echo "<h3>Dërgo njoftim</h3>";
    echo '<form method="POST" action="?page=/njoftim/krijo">';
    echo '<input type="number" name="autori_id" placeholder="ID e autorit" required>';
    echo '<input type="text" name="titulli" placeholder="Titulli" required>';
    echo '<textarea name="permbajtja" placeholder="Përmbajtja" required></textarea>';
    echo '<button type="submit">Dërgo njoftimin</button>';
    echo '</form>';

    echo "<h3>Aktivitetet e publikuara</h3>";

    if (empty($aktivitetet)) {
        echo "<p>Nuk ka aktivitete të publikuara.</p>";
    } else {
        foreach ($aktivitetet as $aktivitet) {
            echo "<p>" . htmlspecialchars($aktivitet['tema'] ?? '') . "</p>";
        }
    }

    echo "<h3>Test-Njoftimet</h3>";

    if (empty($njoftimet)) {
        echo "<p>Nuk ka njoftime.</p>";
    } else {
        foreach ($njoftimet as $njoftim) {
            echo "<p><strong>" .
                htmlspecialchars($njoftim['titulli'] ?? '') .
                "</strong><br>" .
                htmlspecialchars($njoftim['permbajtja'] ?? '') .
                "</p>";

            echo '<form method="POST" action="?page=/njoftim/lexo">';
            echo '<input type="hidden" name="njoftimi_id" value="' . (int)$njoftim['id'] . '">';
            echo '<input type="number" name="prindi_id" placeholder="ID e prindit" required>';
            echo '<button type="submit">Shëno si të lexuar</button>';
            echo '</form>';
        }
    }
});

$metoda = $_SERVER['REQUEST_METHOD'];
$rruga = $_GET['page'] ?? '/';

$router->dispatch($metoda, $rruga);