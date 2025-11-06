<?php include 'login_session.php' ?>
<?php include '../partial/_navbar.php' ?> <!-- Navbar -->
<?php include '../partial/_database.php' ?> <!-- Database connection -->

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AudioFlux</title>
  <link rel="stylesheet" href="inde.css">
  <style>
    body {
      margin: 0;
      font-family: "Poppins", sans-serif;
      background-color: #0d0d0d;
      color: #fff;
    }
    /* Hero Section */
    .hero {
      position: relative;
      height: 100vh;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .hero video {
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      object-fit: cover;
      z-index: -1;
      filter: brightness(0.6);
    }
    .hero-content {
      z-index: 2;
    }
    .hero h1 {
      font-size: 4rem;
      font-weight: 700;
      background: linear-gradient(90deg,#ff0057,#00d4ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .hero p {
      margin-top: 15px;
      font-size: 1.2rem;
      color: #ccc;
    }
    .btn-main {
      margin-top: 20px;
      padding: 12px 28px;
      background: linear-gradient(90deg,#ff0057,#00d4ff);
      border: none;
      border-radius: 30px;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
      text-decoration: none;
    }
    .btn-main:hover {
      opacity: 0.8;
    }

    /* Featured Section */
    .featured {
      padding: 80px 20px;
      text-align: center;
    }
    .featured h2 {
      font-size: 2.5rem;
      margin-bottom: 20px;
      color: #00d4ff;
    }
    .featured p {
      max-width: 700px;
      margin: 0 auto 40px auto;
      color: #aaa;
    }
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px,1fr));
      gap: 25px;
      padding: 20px;
    }
    .product-card {
      background: #1a1a1a;
      border-radius: 20px;
      padding: 20px;
      transition: transform 0.3s;
    }
    .product-card:hover {
      transform: translateY(-8px);
    }
    .product-card img {
      width: 100%;
      border-radius: 12px;
    }
    .product-card h4 {
      margin-top: 15px;
      color: #fff;
    }
    .product-card p {
      color: #aaa;
    }
    .product-card .price {
      margin-top: 10px;
      font-weight: bold;
      color: #ff0057;
    }

  #reviews {
    background: #0d0d0d;
    color: #fff;
    border-radius: 25px;
    padding: 60px 20px;
  }

  #reviews h2 {
    color: #fff;
    letter-spacing: 1px;
  }

  .review-card:hover {
    transform: translateY(-5px);
    transition: all 0.3s ease;
    box-shadow: 0 10px 25px rgba(255, 255, 255, 0.1);
  }

  .pagination .page-link {
    background-color: #222;
    color: #fff;
    border: none;
    border-radius: 50px;
    margin: 0 4px;
  }

  .pagination .page-item.active .page-link {
    background-color: #ff004f;
    color: #fff;
  }

  .pagination .page-link:hover {
    background-color: #ff004f;
    color: #fff;
  }
  </style>
</head>
<body>

<!-- Hero Section with Video -->
<section class="hero">
  <video autoplay muted loop>
    <source src="../images/headphone.mp4" type="video/mp4">
    Your browser does not support the video tag.
  </video>
  <div class="hero-content">
    <h1>Welcome to AudioFlux</h1>
    <p>Immerse yourself in pure sound with our premium headphones.</p>
    <a href="product-page.php" class="btn-main">Shop Now</a>
  </div>
</section>

<!-- Featured Products Section -->

<!-- Reviews Section -->
<section class="container my-5" id="reviews">
  <h2 class="text-center display-5 fw-bold mb-4">What Our Customers Say</h2>
  <p class="text-center lead text-muted mb-5">Real reviews from music lovers worldwide.</p>

  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php
    $limit = 6;
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    if ($page < 1) $page = 1;
    $offset = ($page - 1) * $limit;

    $totalResult = $conn->query("SELECT COUNT(*) AS total FROM reviews");
    $totalRow = $totalResult->fetch_assoc();
    $totalReviews = $totalRow['total'];
    $totalPages = ceil($totalReviews / $limit);

    $result = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC LIMIT $limit OFFSET $offset");

    if ($result->num_rows == 0) {
        echo "<p class='text-center text-muted'>No reviews yet.</p>";
    }

    while ($row = $result->fetch_assoc()):
        $rating = intval($row['rating']);
        $user = htmlspecialchars($row['user_name']);
        $message = htmlspecialchars($row['message']);
    ?>
    <div class="col">
      <div class="review-card shadow-lg border-0 rounded-4 p-4 h-100 d-flex flex-column justify-content-between" 
           style="background: linear-gradient(145deg, #181818, #222); color: #f8f9fa;">
        <div class="d-flex align-items-center mb-3">
          <img src="../images/review-user.jpg" class="rounded-circle me-3 border border-2 border-light" alt="<?= $user ?>" width="60" height="60">
          <div>
            <h5 class="mb-1 fw-semibold text-white"><?= $user ?></h5>
            <div class="review-rating text-warning small">
              <?php
              for ($i = 1; $i <= $rating; $i++) echo '<i class="bi bi-star-fill"></i>';
              for ($i = $rating + 1; $i <= 5; $i++) echo '<i class="bi bi-star"></i>';
              ?>
              <span class="text-light opacity-75 ms-1">(<?= $rating ?>/5)</span>
            </div>
          </div>
        </div>
        <p class="text-light fw-light fst-italic flex-grow-1" style="line-height: 1.7;">“<?= $message ?>”</p>
      </div>
    </div>
    <?php endwhile; ?>
  </div>

  <?php if ($totalPages > 1): ?>
  <nav aria-label="Review Pagination">
    <ul class="pagination justify-content-center mt-5">
      <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
        <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
      </li>
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
        <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
      </li>
    </ul>
  </nav>
  <?php endif; ?>
</section>

<!-- Optional custom style -->



<script>
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('order') === 'success') {
    alert('✅ Your order has been placed successfully!');
  }
</script>

</body>
</html>

<?php include "../partial/_footer.php"; ?>
