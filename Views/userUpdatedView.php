<?php
$title = "Mise à jour utilisateur";
ob_start();
?>

<style>
  .container {
    background: #222; /* خلفية داكنة */
    color: white;
    padding: 30px 40px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.4);
    width: 100%;
    max-width: 600px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 40px auto;
    box-sizing: border-box;
  }
  h2 {
    text-align: center;
    color: #0d6efd; /* أزرق Bootstrap */
    margin-bottom: 25px;
  }
  form div {
    margin-bottom: 20px;
  }
  label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #ddd;
  }
  input[type="text"],
  input[type="email"],
  input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #444;
    border-radius: 6px;
    background-color: #333;
    color: white;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }
  input[type="text"]:focus,
  input[type="email"]:focus,
  input[type="password"]:focus {
    border-color: #0d6efd;
    outline: none;
    background-color: #222;
  }
  .btn {
    padding: 12px 20px;
    font-weight: 700;
    font-size: 1rem;
    border-radius: 6px;
    cursor: pointer;
    border: none;
    display: inline-block;
    text-align: center;
    min-width: 120px;
    margin-right: 10px;
    transition: background-color 0.3s ease;
    user-select: none;
  }
  .btn-primary {
    background-color: #0d6efd;
    color: white;
  }
  .btn-primary:hover {
    background-color: #084cdf;
  }
  .btn-secondary {
    background-color: #6c757d;
    color: white;
    text-decoration: none;
    line-height: 38px;
  }
  .btn-secondary:hover {
    background-color: #565e64;
  }
</style>

<div class="container">
  <h2>Modifier les informations de l'utilisateur</h2>

  <form action="?action=update_user1" method="POST">
    <input type="hidden" name="id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>">

    <div>
      <label for="nom">Nom :</label>
      <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($user['nom'] ?? '') ?>" required>
    </div>

    <div>
      <label for="prenom">Prénom :</label>
      <input type="text" name="prenom" id="prenom" value="<?= htmlspecialchars($user['prenom'] ?? '') ?>" required>
    </div>

    <div>
      <label for="email">Email :</label>
      <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
    </div>

    <div>
      <label for="mot_de_passe">Nouveau mot de passe (laisser vide si inchangé) :</label>
      <input type="password" name="mot_de_passe" id="mot_de_passe">
    </div>

    <button type="submit" class="btn btn-primary">Mettre à jour</button>
    <a href="?action=index" class="btn btn-secondary">Annuler</a>
  </form>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
