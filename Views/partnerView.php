<?php
$title = "Our Partners";
ob_start();
?>

<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f7fa;
    margin: 0;
    padding: 0;
    color: #333;
  }
  .container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 0 20px 60px;
  }
  h1 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 40px;
    font-weight: 800;
    letter-spacing: 1.5px;
  }
  .partners-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(250px,1fr));
    gap: 30px;
  }
  .partner-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    padding: 20px;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .partner-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.15);
  }
  .partner-logo {
    width: 100px;
    height: 100px;
    object-fit: contain;
    margin-bottom: 20px;
  }
  .partner-name {
    font-size: 22px;
    font-weight: 700;
    color: #34495e;
    margin-bottom: 10px;
  }
  .partner-description {
    font-size: 15px;
    color: #666;
    line-height: 1.5;
  }
</style>

<div class="container">
  <h1>Our Partners</h1>

  <div class="partners-grid">
    <div class="partner-card">
      <img src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg" alt="Partner 1 Logo" class="partner-logo" />
      <div class="partner-name">Microsoft</div>
      <div class="partner-description">
        A leading company in technology innovation, providing cutting-edge solutions worldwide.
      </div>
    </div>

    <div class="partner-card">
      <img src="https://upload.wikimedia.org/wikipedia/commons/4/44/Microsoft_logo.svg" alt="Partner 2 Logo" class="partner-logo" />
      <div class="partner-name">Google</div>
      <div class="partner-description">
        Experts in sustainable energy and green technology, committed to a better planet.
      </div>
    </div>

    <div class="partner-card">
      <img src="https://upload.wikimedia.org/wikipedia/commons/f/fa/Apple_logo_black.svg" alt="Partner 3 Logo" class="partner-logo" />
      <div class="partner-name">Apple</div>
      <div class="partner-description">
        Trusted financial advisors delivering customized investment strategies worldwide.
      </div>
    </div>

    <!-- زيد شركاء آخرين هنا بنفس التنسيق -->
  </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
