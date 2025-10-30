<?php
$title = "user profil view";
ob_start();

?>

<html>
    <body>
        <h1>Bienvenue, <?= htmlspecialchars($_SESSION["user"] . " " .  $_SESSION["user1"]) ?></h1>
    </body>
</html>


<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
