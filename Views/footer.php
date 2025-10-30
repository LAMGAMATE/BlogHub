<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cool Animated Footer</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
  /* Footer Container */
  footer {
    background: #0b1120; /* very dark blue-nuit */
    color: #94a3b8; /* soft slate text */
    padding: 20px 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: inset 0 8px 20px -10px #0f172a;
    position: relative;
    overflow: hidden;
  }

  /* Small logo text */
  .footer-logo {
    font-weight: 700;
    font-size: 1.3rem;
    color: #60a5fa; /* soft cool blue */
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: default;
    user-select: none;
    animation: glow 3s ease-in-out infinite alternate;
  }

  /* Glow Animation */
  @keyframes glow {
    0% {
      text-shadow: 0 0 6px #60a5fa88, 0 0 16px #60a5fa66;
      color: #3b82f6;
    }
    100% {
      text-shadow: 0 0 14px #3b82f688, 0 0 32px #2563ebaa;
      color: #2563eb;
    }
  }

  /* Link Styles */
  footer a {
    color: #94a3b8;
    text-decoration: none;
    transition: color 0.3s ease, transform 0.3s ease;
    font-size: 0.9rem;
    display: inline-block;
    margin-bottom: 6px;
  }

  footer a:hover {
    color: #60a5fa;
    transform: translateX(6px);
  }

  /* Social Icons Container */
  .social-icons a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    margin-right: 10px;
    background-color: #1e293b; /* midnight slate */
    color: #60a5fa;
    border-radius: 50%;
    font-size: 18px;
    transition: background-color 0.3s ease, transform 0.4s ease, box-shadow 0.4s ease;
    box-shadow: 0 0 8px transparent;
  }

  /* Social Icons Hover */
  .social-icons a:hover {
    background-color: #3b82f6;
    color: #0f172a;
    transform: scale(1.2) rotate(12deg);
    box-shadow: 0 0 14px #3b82f688;
  }

  /* Bottom line */
  .bottom-text {
    font-size: 0.85rem;
    color: #64748b;
    text-align: center;
    margin-top: 15px;
  }

  /* Responsive Grid */
  @media (max-width: 576px) {
    .footer-row {
      text-align: center;
    }
    .social-icons {
      justify-content: center;
    }
  }
</style>
</head>
<body>

<footer>
  <div class="container">
    <div class="row footer-row align-items-center justify-content-between">
      <div class="col-12 col-md-4 mb-3 mb-md-0 d-flex align-items-center justify-content-center justify-content-md-start">
        <div class="footer-logo">
          <i class="bi bi-lightning-charge-fill"></i> BlogHub
        </div>
      </div>
      
      <div class="col-12 col-md-4 mb-3 mb-md-0 d-flex justify-content-center">
        <nav>
          <a href="#" aria-label="Home">Home</a> &nbsp; | &nbsp;
          <a href="#" aria-label="About">About</a> &nbsp; | &nbsp;
          <a href="#" aria-label="Contact">Contact</a>
        </nav>
      </div>
      
      <div class="col-12 col-md-4 d-flex justify-content-center justify-content-md-end">
        <div class="social-icons">
          <a href="#" aria-label="Twitter"><i class="bi bi-twitter"></i></a>
          <a href="#" aria-label="Discord"><i class="bi bi-discord"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
    </div>

    <div class="bottom-text">
      &copy; 2025 CoolDev. All rights reserved.
    </div>
  </div>
</footer>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
