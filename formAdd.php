<?php
session_start();
if (!isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

$errors = $_SESSION['add_errors'] ?? [];
$values = $_SESSION['add_values'] ?? ['nom' => '', 'prenom' => '', 'points' => ''];
unset($_SESSION['add_errors'], $_SESSION['add_values']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main id="table_container">
        <h1>Ajouter une personne</h1>
        <?php foreach ($errors as $error) { ?>
            <p class="error" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php } ?>
        <form id="form_container" class="person_form" action="addPerson.php" method="post">
            <div class="form_group">
                <label for="form_nom" class="form_label">Nom:</label>
                <input type="text" id="form_nom" name="nom" class="form_field" value="<?php echo htmlspecialchars($values['nom'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form_group">
                <label for="form_prenom" class="form_label">Pr&eacute;nom:</label>
                <input type="text" id="form_prenom" name="prenom" class="form_field" value="<?php echo htmlspecialchars($values['prenom'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form_group">
                <label for="form_points" class="form_label">Points:</label>
                <input type="number" id="form_points" name="points" class="form_field" min="0" step="any" value="<?php echo htmlspecialchars($values['points'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form_actions">
                <button type="submit" id="btn_add" class="btn-add">Ajouter</button>
                <a class="button btn-other" href="index.php">Annuler</a>
            </div>
        </form>
    </main>
</body>
</html>
