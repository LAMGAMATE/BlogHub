<?php
$title = "Créer un account";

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
    margin: 40px auto;
  }
  h2 {
    text-align: center;
    color: #003366;
    margin-bottom: 25px;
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
  input[type="text"],
  input[type="email"],
  input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    border: 2px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
  }
  input[type="text"]:focus,
  input[type="email"]:focus,
  input[type="password"]:focus {
    border-color: #003366;
    outline: none;
  }
  button {
    width: 100%;
    background-color: #003366;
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
    background-color: #0055aa;
  }
</style>

<div class="container">
  <h2>Créer un nouvel utilisateur</h2>

  <form method="POST" action="?action=create_account_user">
    <div>
      <label for="nom">Nom</label>
      <input type="text" id="nom" name="nom" required />
    </div>
    
    <div>
      <label for="prenom">Prénom</label>
      <input type="text" id="prenom" name="prenom" required />
    </div>

    <div>
      <label for="email">Adresse Email</label>
      <input type="email" id="email" name="email" required />
    </div>

    <div>
      <label for="mot_de_passe">Mot de passe</label>
      <input type="password" id="mot_de_passe" name="mot_de_passe" required />
    </div>

    <button type="submit">Créer l'utilisateur</button>
  </form>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>