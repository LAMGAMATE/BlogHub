<?php
$title = "About Us";
ob_start();
?>

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: #f9fafb;
    margin: 0;
    padding: 0;
    color: #333;
  }
  .about-container {
    max-width: 900px;
    margin: 60px auto 100px;
    padding: 0 20px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
  }
  .about-header {
    text-align: center;
    padding: 40px 20px 30px;
    border-bottom: 1px solid #eee;
  }
  .about-header h1 {
    font-size: 3rem;
    font-weight: 900;
    color: #2c3e50;
    margin-bottom: 10px;
    letter-spacing: 1.5px;
  }
  .about-header p {
    font-size: 1.2rem;
    color: #777;
    max-width: 600px;
    margin: 0 auto;
  }
  .about-content {
    padding: 40px 30px;
    line-height: 1.7;
    font-size: 1.1rem;
    color: #555;
  }
  .about-content strong {
    color: #2c3e50;
  }
  .values {
    display: flex;
    justify-content: space-around;
    margin-top: 50px;
    gap: 20px;
    flex-wrap: wrap;
  }
  .value-box {
    background: #e3f2fd;
    flex: 1 1 250px;
    border-radius: 12px;
    padding: 30px 20px;
    text-align: center;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
  }
  .value-box:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
  }
  .value-icon {
    font-size: 3.5rem;
    color: #1976d2;
    margin-bottom: 20px;
  }
  .value-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #0d47a1;
    margin-bottom: 10px;
  }
  .value-desc {
    color: #444;
    font-size: 1rem;
  }

  /* Responsive */
  @media (max-width: 600px) {
    .about-header h1 {
      font-size: 2.3rem;
    }
    .values {
      flex-direction: column;
      gap: 30px;
    }
  }
</style>

<div class="about-container">
  <div class="about-header">
    <h1>About Our Blog Platform</h1>
    <p>Discover stories, insights, and updates from our passionate community. We bring you the best content on technology, lifestyle, and more.</p>
  </div>

  <div class="about-content">
    <p>Welcome to our <strong>blog website</strong>, a place where ideas come alive and knowledge flows freely. Our mission is to create a platform that connects readers with engaging, informative, and inspiring content.</p>
    <p>We believe in <strong>quality over quantity</strong>, making sure every article is well-researched and thoughtfully written. Whether you're here to learn something new, find inspiration, or just enjoy a good read, we've got you covered.</p>
    <p>Our community is built on <strong>trust, creativity, and passion</strong>. We encourage diverse voices and welcome feedback to keep improving our platform every day.</p>

    <div class="values">
      <div class="value-box">
        <div class="value-icon">💡</div>
        <div class="value-title">Innovation</div>
        <div class="value-desc">We bring fresh ideas and unique perspectives to keep you ahead in the fast-paced world.</div>
      </div>
      <div class="value-box">
        <div class="value-icon">🌍</div>
        <div class="value-title">Community</div>
        <div class="value-desc">Connecting people through shared interests and valuable content is our top priority.</div>
      </div>
      <div class="value-box">
        <div class="value-icon">🔒</div>
        <div class="value-title">Integrity</div>
        <div class="value-desc">We ensure honest, accurate, and ethical content to maintain your trust.</div>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>