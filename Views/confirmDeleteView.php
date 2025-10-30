<?php
$title = "Confirmer la suppression du compte";
ob_start();
?>

<style>
    .container {
        background: white;
        padding: 30px 40px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
        box-sizing: border-box;
    }
    h2 {
        text-align: center;
        color: #dc3545;
        margin-bottom: 25px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    form div {
        margin-bottom: 20px;
    }
    label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: #333;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid #ced4da;
        border-radius: 6px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    input[type="password"]:focus {
        border-color: #dc3545;
        outline: none;
    }
    button {
        width: 100%;
        background-color: #dc3545;
        color: white;
        padding: 12px;
        font-size: 1.1rem;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 700;
        transition: background-color 0.3s ease;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    button:hover {
        background-color: #b02a37;
    }
    .error {
        background-color: #f8d7da;
        color: #842029;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-weight: 700;
        text-align: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
</style>

<div class="container">
    <h2>Confirmer la suppression de votre compte</h2>

    <?php
    if (isset($error)) {
        ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php
    }
    ?>

    <form method="post" action="index.php?action=confirm_delete_account">
        <div>
            <label for="password">Mot de passe :</label>
            <input type="password" name="password" id="password" required>
        </div>
        <button type="submit">Supprimer mon compte</button>
    </form>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . "/layout.php";
?>
