<?php
session_start();
if (!isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

$errors = $_SESSION['delete_errors'] ?? [];
$id = $_SESSION['delete_id'] ?? '';
unset($_SESSION['delete_errors'], $_SESSION['delete_id']);

if (isset($_GET['selected']) && is_array($_GET['selected'])) {
    if (count($_GET['selected']) === 1 && is_string($_GET['selected'][0] ?? null)) {
        $id = $_GET['selected'][0];
    } elseif (count($_GET['selected']) > 1) {
        $errors[] = 'Cochez une seule ligne ou saisissez le numero de la ligne a supprimer.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main id="table_container">
        <h1>Supprimer une personne</h1>
        <p>Saisissez le numero de la ligne a supprimer.</p>
        <?php foreach ($errors as $error) { ?>
            <p class="error" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php } ?>
        <form id="form_container" class="person_form" action="deletePerson.php" method="post">
            <div class="form_group">
                <label for="form_id" class="form_label">ID:</label>
                <input type="number" id="form_id" name="id" class="form_field" min="1" step="1" value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form_actions">
                <button type="submit" id="btn_delete" class="btn-del">Supprimer</button>
                <a class="button btn-other" href="index.php">Annuler</a>
            </div>
        </form>
    </main>
</body>
</html>
