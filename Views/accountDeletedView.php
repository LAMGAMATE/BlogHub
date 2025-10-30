<?php
$title = "Compte Supprimé";
ob_start();
?>

<h2>Suppression du compte</h2>

<?= $message ?>

<a href="index.php">Retour à la page d'accueil</a>

<?php
$content = ob_get_clean();
require_once __DIR__ . "/layout.php";
?>
<?php
$title = "Compte Supprimé";
ob_start();
?>

<h2>Suppression du compte</h2>

<?= $message ?>

<a href="index.php">Retour à la page d'accueil</a>

<?php
$content = ob_get_clean();
require_once __DIR__ . "/layout.php";
?>
