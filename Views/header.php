<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta property="og:image" content="https://bloghub.wuaze.com/preview.png?v=4" />
   <meta property="og:title" content="BlogHub" />
   <meta property="og:description" content="website bloghub" />
   <meta property="og:url" content="https://bloghub.wuaze.com" />
   <meta property="og:type" content="website" />
  <title>Header</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />
  
  <style>
  body {
    background-color: #050b18; /* Matches sombre blue-nuit background */
  }

  .navbar {
    background: linear-gradient(90deg, #0a0f1c, #162236, #1e2e45); /* deepened the blues */
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
  }

  .navbar-brand img {
    filter: drop-shadow(0 0 6px rgba(173, 216, 230, 0.15)); 
        border-radius: 20px; /* Add this line for rounded corners */

    /* subtle cool glow */
  }

  .nav-link {
    color: #e2e8f0 !important; /* light gray-blue for better readability */
    font-weight: 500;
    position: relative;
    transition: color 0.3s ease;
  }

  .nav-link::after {
    content: "";
    position: absolute;
    width: 0%;
    height: 2px;
    background-color: #7dd3fc; /* soft cyan blue */
    left: 0;
    bottom: 0;
    transition: 0.3s;
  }

  .nav-link:hover {
    color: #7dd3fc !important;
  }

  .nav-link:hover::after {
    width: 100%;
  }

  .dropdown-menu {
    background-color: #0f172a !important; /* dark slate blue */
    border-radius: 10px;
    padding: 10px 0;
    min-width: 160px;
    box-shadow: 0 8px 18px rgba(0, 0, 0, 0.6);
  }

  .dropdown-menu .dropdown-item {
    color: #f1f5f9 !important;
    border-radius: 5px;
    transition: background 0.3s, color 0.3s;
  }

  .dropdown-menu .dropdown-item:hover,
  .dropdown-menu .dropdown-item:focus {
    background-color: #38bdf8;
    color: #0f172a !important;
    outline: none;
  }

  .btn-outline-light.dropdown-toggle {
    color: #cbd5e1;
    border-color: #7dd3fc;
    transition: all 0.3s ease;
  }

  .btn-outline-light.dropdown-toggle:hover,
  .btn-outline-light.dropdown-toggle:focus {
    background-color: #7dd3fc;
    color: #0f172a;
    border-color: #7dd3fc;
    box-shadow: none;
  }

  .btn-outline-light a,
  .btn-primary a,
  .btn-outline-warning a {
    color: inherit;
    text-decoration: none;
  }

  .btn-outline-light:hover {
    background-color: #7dd3fc;
    color: #0f172a;
  }

  .btn-primary {
    background-color: #3b82f6;
    border: none;
  }

  .btn-primary:hover {
    background-color: #2563eb;
  }

  .btn-outline-warning {
    border-color: #fbbf24;
  }

  .btn-outline-warning:hover {
    background-color: #fbbf24;
    color: #111827 !important;
  }

  .dropdown-divider {
    border-top: 1px solid #334155;
  }

  .text-danger:hover {
    color: #ef4444 !important;
  }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark py-3">
  <div class="container-fluid">
    <!-- Logo -->
    <a class="navbar-brand" href="#">
    <a class="navbar-brand" href="index.php?action=Acceuil"><img src="Views/luffy.png?v=19" alt="Logo" height="60" style="border-radius: 60%;" /></a>
    </a>

    <!-- Toggle for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
      <ul class="navbar-nav gap-4">
        <li class="nav-item"><a class="nav-link" href="index.php?action=Acceuil">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?action=partners">Partners</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="supportDropdown" role="button" data-bs-toggle="dropdown">
            Support
          </a>
          <ul class="dropdown-menu" aria-labelledby="supportDropdown">
            <li><a class="dropdown-item" href="#">Help Center</a></li>
            <li><a class="dropdown-item" href="#">Community</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link" href="?action=blog">Blog</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?action=about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?action=contactUS">Contact Us</a></li>
      </ul>
    </div>

    <!-- Right buttons -->
    <div class="d-flex align-items-center gap-3">
      <!-- Language Dropdown -->
      <div class="dropdown me-2">
        <button class="btn btn-outline-light dropdown-toggle rounded-pill px-3" type="button" id="langDropdown" data-bs-toggle="dropdown" aria-expanded="false">
          <i class="bi bi-globe2 me-1"></i> EN
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="langDropdown">
          <li><a class="dropdown-item" href="#">FR</a></li>
          <li><a class="dropdown-item" href="#">AR</a></li>
          <li><a class="dropdown-item" href="#">EN</a></li>
        </ul>
      </div>

      <?php if (!isset($_SESSION["user"]) && !isset($_SESSION["admin"])): ?>
        <button class="btn btn-outline-light rounded-pill px-4">
          <a href="?action=login">Login</a>
        </button>
        <button class="btn btn-primary rounded-pill px-4">
          <a href="?action=create_user">Create Account</a>
        </button>

      <?php elseif (isset($_SESSION["admin"])): ?>
        <div class="dropdown">
          <button class="btn btn-outline-warning dropdown-toggle rounded-pill px-4" type="button" id="adminDropdown" data-bs-toggle="dropdown">
            Bonjour Admin <?= htmlspecialchars($_SESSION["admin"]) ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
            <li><a class="dropdown-item" href="?action=manage_article">Manage Article</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="?action=logout">Logout</a></li>
          </ul>
        </div>

      <?php else: ?>
        <div class="dropdown">
          <button class="btn btn-outline-light dropdown-toggle rounded-pill px-4" type="button" id="userDropdown" data-bs-toggle="dropdown">
            Bonjour, <?= htmlspecialchars($_SESSION["user"]) ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <li><a class="dropdown-item" href="?action=update_profile&id=<?= $_SESSION['user_id'] ?>">Update your profile</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="?action=delete_account" onclick="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ?');">Delete Account</a></li>
            <li><a class="dropdown-item text-danger" href="?action=logout">Logout</a></li>
          </ul>
        </div>
      <?php endif; ?>
    </div>
  </div>
</nav>

</body>
</html>