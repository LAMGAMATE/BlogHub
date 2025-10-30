<?php
$title = "Accueil";
ob_start();
?>

<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  html, body {
    height: 100%;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #0b0f1a;
    color: #f1f1f1;
    scroll-behavior: smooth;
    overflow-x: hidden;
  }

  .hero {
    min-height: 100vh;
    width: 100vw;
    padding-top: 80px;
    background:
      linear-gradient(145deg, rgba(11, 15, 26, 0.95), rgba(26, 21, 41, 0.9)),
      url('https://images.unsplash.com/photo-1503264116251-35a269479413?auto=format&fit=crop&w=1950&q=80') center/cover no-repeat;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 0 20px;
    animation: fadeIn 1.5s ease-in-out;
  }

  @keyframes fadeIn {
    0% {opacity: 0; transform: translateY(20px);}
    100% {opacity: 1; transform: translateY(0);}
  }

  .hero h1 {
    font-size: 3.2rem;
    font-weight: 900;
    margin-bottom: 20px;
    color: #facc15;
    text-shadow: 0 0 18px rgba(250, 204, 21, 0.6);
  }

  .hero p {
    font-size: 1.4rem;
    max-width: 720px;
    margin-bottom: 20px;
    color: #e5e5e5;
  }

  .hero .typing {
    font-size: 1.2rem;
    font-weight: 600;
    border-right: 3px solid #facc15;
    padding-right: 8px;
    min-height: 32px;
    color: #fff;
    margin-bottom: 30px;
  }

  .hero button {
    background-color: #facc15;
    color: #111827;
    padding: 14px 40px;
    font-size: 1.1rem;
    font-weight: bold;
    border: none;
    border-radius: 40px;
    cursor: pointer;
    box-shadow: 0 8px 25px rgba(250, 204, 21, 0.3);
    transition: all 0.3s ease;
  }

  .hero button:hover {
    background-color: #eab308;
    transform: scale(1.05);
    box-shadow: 0 12px 30px rgba(250, 204, 21, 0.5);
  }

  @media (max-width: 768px) {
    .hero h1 { font-size: 2.2rem; }
    .hero p, .hero .typing { font-size: 1rem; }
    .hero button { padding: 12px 30px; font-size: 1rem; }
  }
</style>



<div class="hero">
  <h1>Bienvenue sur BlogHub</h1>
  <p>Une plateforme dédiée aux esprits curieux et aux passionnés de contenu.</p>
  <div class="typing" id="typed-text"></div>
  <a href="index.php?action=blog"><button onclick="window.location.href="#">Explorez maintenant</button></a>
</div>

<script>
  const phrases = [
    "Lisez les articles les plus récents 📰",
    "Partagez vos idées avec le monde 🌍",
    "Explorez des sujets captivants 🔍",
    "Rejoignez notre communauté de blogueurs ✍️"
  ];
  let currentPhrase = 0;
  let currentChar = 0;
  const typedText = document.getElementById("typed-text");

  function type() {
    if (currentChar < phrases[currentPhrase].length) {
      typedText.textContent += phrases[currentPhrase].charAt(currentChar);
      currentChar++;
      setTimeout(type, 60);
    } else {
      setTimeout(erase, 1500);
    }
  }

  function erase() {
    if (currentChar > 0) {
      typedText.textContent = phrases[currentPhrase].substring(0, currentChar - 1);
      currentChar--;
      setTimeout(erase, 30);
    } else {
      currentPhrase = (currentPhrase + 1) % phrases.length;
      setTimeout(type, 500);
    }
  }

  document.addEventListener("DOMContentLoaded", function () {
    type();
  });
</script>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
