<?php
session_start();
if (!isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

$persons = $_SESSION['persons'];
$lignes = count($persons);
$points = 0;
foreach ($persons as $person) {
    $points += $person['points'];
}

// Le TP, slide 10, demande un JSON avec les cles data, lignes et points.
$json = json_encode(['data' => $persons, 'lignes' => $lignes, 'points' => $points], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main id="table_container">
        <h1>Console Tableau</h1>
        <pre id="persons_json"><?php echo htmlspecialchars($json, ENT_QUOTES, 'UTF-8'); ?></pre>
        <a class="button btn-other" href="index.php">Retour</a>
    </main>
</body>
</html>
