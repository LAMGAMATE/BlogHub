<?php
$title = "Contact Us";
ob_start();
?>

<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f0f4f9;
    margin: 0;
    padding: 0;
    color: #333;
  }
  .contact-info-container {
    max-width: 700px;
    background: white;
    margin: 60px auto;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 14px 40px rgba(0,0,0,0.12);
  }
  h2 {
    text-align: center;
    margin-bottom: 35px;
    font-weight: 900;
    color: #2c3e50;
    letter-spacing: 2px;
  }
  .info-item {
    display: flex;
    align-items: center;
    margin-bottom: 25px;
    font-size: 18px;
    color: #444;
  }
  .info-icon {
    width: 32px;
    height: 32px;
    margin-right: 20px;
    color: #1976d2;
    flex-shrink: 0;
  }
  a.info-link {
    color: #1976d2;
    text-decoration: none;
    font-weight: 600;
  }
  a.info-link:hover {
    text-decoration: underline;
  }
  .info-description {
    margin-top: 10px;
    font-size: 15px;
    color: #666;
  }
</style>

<div class="contact-info-container">
  <h2>Contact Us</h2>

  <div class="info-item">
    <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M21 15.46l-5.27-.61a1 1 0 0 0-1.11.7l-1.3 3.61a16.18 16.18 0 0 1-7.36-7.36l3.61-1.3a1 1 0 0 0 .7-1.11L8.54 3H4a1 1 0 0 0-1 1 19 19 0 0 0 19 19 1 1 0 0 0 1-1v-4.54z"/></svg>
    <div>
      <div><strong>Phone:</strong> <a class="info-link" href="tel:+212612345678">+212 6 12 34 56 78</a></div>
      <div><strong>WhatsApp:</strong> <a class="info-link" href="https://wa.me/212612345678" target="_blank">+212 6 12 34 56 78</a></div>
    </div>
  </div>

  <div class="info-item">
    <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 2l-8 5-8-5h16zm0 12H4V8l8 5 8-5v10z"/></svg>
    <div>
      <div><strong>Email:</strong> <a class="info-link" href="mailto:contact@yourdomain.com">contact@yourdomain.com</a></div>
      <div><strong>Support:</strong> <a class="info-link" href="mailto:support@yourdomain.com">support@yourdomain.com</a></div>
    </div>
  </div>

  <div class="info-item">
    <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.14 2 5 5.14 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.86-3.14-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
    <div>
      <div><strong>Address:</strong></div>
      <div class="info-description">
        123 Main Street, Casablanca, Morocco
      </div>
    </div>
  </div>

  <div class="info-item">
    <svg class="info-icon" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3a9 9 0 1 0 9 9 9 9 0 0 0-9-9zm3.93 12.36a7.2 7.2 0 0 1-7.87 0 5.48 5.48 0 0 1-1.63-1.65l2.15-1.22a3.77 3.77 0 0 0 4.16 0l2.15 1.22a5.48 5.48 0 0 1-1.56 1.65zm-5.4-6.13a2.43 2.43 0 1 1 2.43 2.43 2.43 2.43 0 0 1-2.43-2.43z"/></svg>
    <div>
      <div><strong>Follow Us:</strong></div>
      <div class="info-description">
        <a class="info-link" href="https://facebook.com/yourpage" target="_blank">Facebook</a> | 
        <a class="info-link" href="https://twitter.com/yourhandle" target="_blank">Twitter</a> | 
        <a class="info-link" href="https://linkedin.com/company/yourcompany" target="_blank">LinkedIn</a>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . "/layout.php";
?>
