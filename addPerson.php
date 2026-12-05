<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['persons'])) {
    header('Location: index.php');
    exit;
}

$nom = is_string($_POST['nom'] ?? null) ? trim($_POST['nom']) : '';
$prenom = is_string($_POST['prenom'] ?? null) ? trim($_POST['prenom']) : '';
$pointsInput = is_string($_POST['points'] ?? null) ? trim($_POST['points']) : '';
$errors = [];

// Validation cote serveur avec des conditions (cours, slide 67).
if ($nom === '') {
    $errors[] = 'Le nom est obligatoire.';
}
if ($prenom === '') {
    $errors[] = 'Le prenom est obligatoire.';
}
if (!is_numeric($pointsInput) || !is_finite((float) $pointsInput) || (float) $pointsInput < 0) {
    $errors[] = 'Les points doivent etre un nombre positif ou nul.';
}

if (count($errors) > 0) {
    $_SESSION['add_errors'] = $errors;
    $_SESSION['add_values'] = ['nom' => $nom, 'prenom' => $prenom, 'points' => $pointsInput];
    header('Location: formAdd.php', true, 303);
    exit;
}

// Conversion numerique (cours, slide 62).
$points = $pointsInput + 0;
$_SESSION['persons'][] = ['nom' => $nom, 'prenom' => $prenom, 'points' => $points];

// Redirection apres POST (TP, slides 8-9) : un rechargement ne renvoie pas le formulaire.
header('Location: index.php', true, 303);
exit;
