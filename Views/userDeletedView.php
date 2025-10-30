<?php
$title = "Utilisateur supprimé";

ob_start();
?>

<h2>Utilisateur supprimé avec succès </h2>
<p>L'utilisateur a été retiré du système.</p>

<a href="?action=index">Retour à l'accueil</a>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
