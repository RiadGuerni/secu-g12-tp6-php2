<?php
// Sessions et superglobales $_SESSION, $_POST, $_GET et $_SERVER (cours, slide 76).
session_start();

if (!isset($_SESSION['persons'])) {
    // Tableau associatif (cours, slide 64), avec les valeurs du TP, slide 7.
    $persons = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15],
    ];
    $_SESSION['persons'] = $persons;
} else {
    $persons = $_SESSION['persons'];
}

// Nombre d'elements avec count() (cours, slide 65).
$lignes = count($persons);
$points = 0;
// Boucle foreach (cours, slide 69).
foreach ($persons as $person) {
    // Addition (cours, slide 66).
    $points += $person['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Persons - PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main id="table_container">
        <form action="formDelete.php" method="get">
            <table>
                <thead>
                    <tr>
                        <th class="col_number">N&deg;</th>
                        <th class="col_text">Nom</th>
                        <th class="col_text">Pr&eacute;nom</th>
                        <th class="col_number">Points</th>
                        <th class="col_chkbox">Select</th>
                    </tr>
                </thead>
                <tbody id="table_body">
                    <?php
                    foreach ($persons as $index => $person) {
                        $numero = $index + 1;
                    ?>
                        <tr class="row">
                            <td class="col_number"><?php echo $numero; ?></td>
                            <?php // echo (cours, slide 61) ; echapper les noms avant leur affichage HTML. ?>
                            <td class="col_text"><?php echo htmlspecialchars($person['nom'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="col_text"><?php echo htmlspecialchars($person['prenom'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="col_number"><?php echo $person['points']; ?></td>
                            <td class="col_chkbox">
                                <input type="checkbox" name="selected[]" value="<?php echo $numero; ?>" aria-label="Selectionner la ligne <?php echo $numero; ?>">
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div id="container_summary">
                <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
                <p id="p2"></p>
                <p id="p3">Total point(s)= <?php echo $points; ?></p>
            </div>
            <div id="container_btn">
                <button type="submit" id="btn_console" class="btn-consol" formaction="dataJson.php">Console Tableau</button>
                <button type="submit" id="btn_delete" class="btn-del">Supprimer</button>
                <button type="submit" id="btn_add" class="btn-add" formaction="formAdd.php">Ajouter</button>
            </div>
        </form>
    </main>
</body>
</html>
