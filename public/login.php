<?php
require_once __DIR__ . '/../startup/Bootstrap.php';

$app = Bootstrap::start();
$authService = $app['authService'];

$gabim = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $fjalekalimi = $_POST['fjalekalimi'] ?? '';

    if ($authService->kycu($email, $fjalekalimi)) {
        header('Location: index.php');
        exit;
    } else {
        $gabim = 'Email ose fjalëkalim i pasaktë.';
    }
}
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kyçja - EduTrack</title>
</head>
<body>

    <h1>EduTrack</h1>
    <h2>Kyçuni në llogarinë tuaj</h2>

    <?php if ($gabim !== ''): ?>
        <p style="color: red;">
            <?= htmlspecialchars($gabim) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Email:</label><br>
        <input type="email" name="email" required>
        <br><br>

        <label>Fjalëkalimi:</label><br>
        <input type="password" name="fjalekalimi" required>
        <br><br>

        <button type="submit">Kyçu</button>

    </form>

</body>
</html>