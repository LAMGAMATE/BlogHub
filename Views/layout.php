<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <meta property="og:image" content="https://bloghub.wuaze.com/preview.png?v=4" />
<meta property="og:title" content="BlogHub" />
<meta property="og:description" content="website bloghub" />
<meta property="og:url" content="https://bloghub.wuaze.com" />
<meta property="og:type" content="website" />

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-DYLFH93HJ9"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-DYLFH93HJ9');
</script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title><?= isset($title) ? htmlspecialchars($title) : 'Mon site' ?></title>
     <style>
  body, html {
    margin: 0;
    padding: 0;
    height: 100%;
    display: flex;
    flex-direction: column;
    background-color: #0b1120; /* deep blue-nuit */
    color: #e2e8f0; /* soft light slate */
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }

  main {
    flex: 1;
    display: flex;
    justify-content: center; /* center horizontally */
    align-items: center;    /* center vertically */
    padding: 20px;
    background-color: #0f172a; /* slightly lighter dark blue for content area */
    color: #cbd5e1; /* softer text color */
    box-shadow: inset 0 0 20px rgba(15, 23, 42, 0.4);
  }

  footer {
    background-color: #1e293b; /* slate dark */
    color: #94a3b8;
    text-align: center;
    padding: 15px 10px;
    font-size: 0.9rem;
    
  }

  footer a {
    color: #60a5fa;
    text-decoration: none;
  }

  footer a:hover {
    text-decoration: underline;
  }
</style>
</head>
<body>

    <header>
        <?php require "header.php" ?>
    </header>

    <main>
        <?= $content ?? '' ?>
    </main>

    <footer>
        <?php require "footer.php" ?>
    </footer>

</body>
</html>
