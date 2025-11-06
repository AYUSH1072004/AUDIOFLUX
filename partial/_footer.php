<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Footer</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    footer {
      background-color: #0d0d0d;
      color: #ccc;
      font-family: 'Poppins', sans-serif;
      padding: 60px 0 30px;
    }

    footer h5 {
      color: #00d4ff;
      font-weight: 600;
      margin-bottom: 20px;
    }

    footer a {
      color: #ccc;
      text-decoration: none;
      transition: 0.3s;
    }

    footer a:hover {
      background: linear-gradient(90deg,#ff0057,#00d4ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      transform: scale(1.05);
    }

    .footer-social i {
      font-size: 1.5rem;
      margin-right: 15px;
      transition: 0.3s;
      color: #ccc;
    }

    .footer-social i:hover {
      color: #ff0057;
      transform: scale(1.2);
    }

    .footer-row {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      margin-bottom: 40px;
    }

    .footer-col {
      flex: 1 1 200px;
      margin-bottom: 20px;
    }

    .footer-bottom {
      text-align: center;
      border-top: 1px solid #333;
      padding-top: 15px;
      font-size: 0.9rem;
      color: #888;
    }
  </style>
</head>
<body>

<footer>
  <div class="container">
    <div class="footer-row">

      <!-- Logo & About -->
      <div class="footer-col">
        <h5>AudioFlux</h5>
        <p>© 2025 AudioFlux. All rights reserved.</p>
        <p>Immerse yourself in premium sound quality.</p>
      </div>

      <!-- Quick Links -->
      <div class="footer-col">
        <h5>Quick Links</h5>
        <p><a href="index.php">Home</a></p>
        <p><a href="product-page.php">Products</a></p>
        <p><a href="about.php">About</a></p>
        <p><a href="contact.php">Contact</a></p>
      </div>

      <!-- Contact -->
      <div class="footer-col">
        <h5>Contact</h5>
        <p><i class="fas fa-home"></i> CUshah, Surendranagr</p>
        <p><i class="fas fa-envelope"></i> pankajmm35@gmail.com</p>
        <p><i class="fas fa-phone"></i> +91 7490082668</p>
      </div>

    </div>

    <!-- Social Icons -->
    <div class="text-center footer-social">
      <a href="https://www.facebook.com/jaydip.mangroliya.56/"><i class="fab fa-facebook-f"></i></a>
      <a href="https://www.instagram.com/pankaj_hm/"><i class="fab fa-instagram"></i></a>
      <a href="https://www.linkedin.com/in/pankaj-manganiya-080a30308"><i class="fab fa-linkedin"></i></a>
      <a href="https://github.com/AVP646"><i class="fab fa-github"></i></a>
    </div>

    <div class="footer-bottom mt-4">
      Designed & Developed by AudioFlux
    </div>
  </div>
</footer>

</body>
</html>
