<?php 
if (isset($_SESSION["admin"])) {
    header("Location: index.php?action=admin_profile");
    exit();
}
?>

<?php
$title = "Connexion Admin";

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
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  h2 {
    text-align: center;
    color: #333;
    margin-bottom: 25px;
  }
  .error-message {
    background-color: #f8d7da;
    color: #842029;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 20px;
    font-weight: 700;
    text-align: center;
  }
  form div {
    margin-bottom: 20px;
  }
  label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #333;
  }
  input[type="email"],
  input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #ced4da;
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }
  input[type="email"]:focus,
  input[type="password"]:focus {
    border-color: #0d6efd;
    outline: none;
  }
  button {
    width: 100%;
    background-color: #0d6efd;
    color: white;
    padding: 12px;
    font-size: 1.1rem;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 700;
    transition: background-color 0.3s ease;
  }
  button:hover {
    background-color: #0b5ed7;
  }

  .user-link {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #0d6efd;
    font-weight: bold;
    text-decoration: none;
    transition: color 0.3s ease;
  }

  .user-link:hover {
    color: #0b5ed7;
    text-decoration: underline;
  }
</style>

<div class="container">
  <h2>Connexion Admin</h2>

  <?php
  $error = $_GET["error"] ?? null;
  if ($error == 1) {
    echo "<div class='error-message'>Email ou mot de passe incorrect.</div>";
  }
  ?>

  <form method="POST" action="?action=login_admin">
    <div>
      <label for="email">Adresse Email</label>
      <input type="email" id="email" name="email" required>
    </div>

    <div>
      <label for="mot_de_passe">Mot de passe</label>
      <input type="password" id="mot_de_passe" name="mot_de_passe" required>
    </div>

    <button type="submit">Se connecter</button>
  </form>

  <!-- زر الرجوع كمستخدم -->
  <a class="user-link" href="index.php?action=login">👤 Se connecter comme utilisateur</a>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
