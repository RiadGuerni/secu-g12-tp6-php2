<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

$idInput = is_string($_POST['id'] ?? null) ? trim($_POST['id']) : '';
$id = filter_var($idInput, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false || !isset($_SESSION['persons'][$id - 1])) {
    $_SESSION['delete_errors'] = ['Cet ID ne correspond a aucune ligne du tableau.'];
    $_SESSION['delete_id'] = $idInput;
    header('Location: formDelete.php', true, 303);
    exit;
}

// Suppression et reindexation avec array_splice() (cours, slide 65).
array_splice($_SESSION['persons'], $id - 1, 1);

header('Location: index.php', true, 303);
exit;
