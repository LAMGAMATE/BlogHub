<?php
$title = "Login profile";
ob_start();
?>

<html>
    <body>
        <h1>Bienvenue, 
            <?php 
            if (isset($_SESSION["admin"]) && isset($_SESSION["admin1"])) {
                echo htmlspecialchars($_SESSION["admin"] . " " . $_SESSION["admin1"]);
            } elseif (isset($_SESSION["user"]) && isset($_SESSION["user1"])) {
                echo htmlspecialchars($_SESSION["user"] . " " . $_SESSION["user1"]);
            } else {
                echo "Invité"; // في حالة ماكان حتى واحد مسجل
            }
            ?>
        </h1>
    </body>
</html>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
