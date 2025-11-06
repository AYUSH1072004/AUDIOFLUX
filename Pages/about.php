<?php include 'login_session.php' ?>
<?php include '../partial/_navbar.php' ?> <!-- Navbar -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us 🎧 | AudioFlux</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- AOS Animate On Scroll CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #0d0d0d;
      color: #fff;
    }
    .hero {
      height: 30vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #00d4ff;
      text-shadow: 2px 2px 4px rgba(0,212,255,0.3);
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
    }
    .section {
      padding: 60px 20px;
    }
    .section h2 {
      font-weight: 700;
      margin-bottom: 20px;
      color: #00d4ff;
    }
    .section p {
      font-size: 1.1rem;
      line-height: 1.8rem;
      color: #ccc;
    }
    .btn-main {
      background: linear-gradient(135deg, #00d4ff, #ff0057);
      color: #fff;
      border-radius: 50px;
      padding: 10px 30px;
      font-weight: 600;
      transition: all 0.3s ease;
      text-decoration: none;
    }
    .btn-main:hover {
      background: linear-gradient(135deg, #ff0057, #00d4ff);
      color: #fff;
    }
    .story-img {
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }
  </style>
</head>
<body>

  <!-- Hero Banner -->
  <div class="hero my-1">
    <h1 data-aos="fade-down">About AudioFlux 🎧</h1>
  </div>

  <!-- Our Story Section -->
  <div class="container section">
    <div class="row align-items-center">
      <div class="col-lg-6" data-aos="fade-right">
        <img src="../images/audioflux-story.webp" alt="AudioFlux Story" class="img-fluid story-img">
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <h2>Our Story</h2>
        <p>
          AudioFlux was born from a passion for sound. 🎧 We are dedicated to delivering high-quality headphones and audio devices that bring music, gaming, and entertainment to life.
        </p>
        <p>
          From sleek wireless earbuds to powerful over-ear headphones, our mission is to provide premium sound experiences for every lifestyle.
        </p>
        <a href="contact.php" class="btn-main mt-3">Contact Us</a>
      </div>
    </div>
  </div>

  <!-- AOS Animation JS -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 1000 });
  </script>
</body>
</html>

<?php include "../partial/_footer.php"; ?>
