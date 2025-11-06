<?php include 'login_session.php'; ?>
<?php include "../partial/_navbar.php"; ?>
<?php include "../partial/_database.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Headphone Details | AUDIOFLUX</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: radial-gradient(circle at top left, #111, #000);
      color: #fff;
      min-height: 100vh;
      overflow-x: hidden;
    }

    .product-container {
      margin-top: 80px;
      padding: 50px 20px;
      max-width: 1100px;
      background: rgba(255,255,255,0.05);
      border-radius: 20px;
      backdrop-filter: blur(12px);
      border: 1px solid rgba(255,255,255,0.1);
      box-shadow: 0 10px 40px rgba(0,0,0,0.6);
    }

    .product-image {
      width: 100%;
      border-radius: 16px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.4);
    }

    .product-info h2 {
      font-weight: 700;
      color: #00bcd4;
      margin-bottom: 10px;
    }

    .product-info p {
      color: #ccc;
      line-height: 1.7;
      margin-bottom: 10px;
    }

    .price {
      font-size: 1.8rem;
      font-weight: 700;
      color: #00e5ff;
      margin-top: 10px;
    }

    .in-stock {
      background: #00b894;
      color: #fff;
      padding: 5px 15px;
      border-radius: 20px;
      font-weight: 600;
      display: inline-block;
    }

    .out-stock {
      background: #d63031;
      color: #fff;
      padding: 5px 15px;
      border-radius: 20px;
      font-weight: 600;
      display: inline-block;
    }

    .feature-box {
      background: rgba(255,255,255,0.08);
      padding: 20px;
      border-radius: 15px;
      margin-top: 25px;
      color: #ccc;
    }

    .btn-cart {
      background: linear-gradient(90deg, #00bcd4, #007bff);
      color: #fff;
      border: none;
      padding: 12px 30px;
      border-radius: 50px;
      font-weight: 600;
      transition: all 0.3s ease;
      margin-top: 20px;
    }

    .btn-cart:hover {
      background: linear-gradient(90deg, #007bff, #00bcd4);
      transform: translateY(-2px);
    }

    .quantity-box {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: 20px;
    }

    .quantity-box input {
      width: 80px;
      text-align: center;
      border: none;
      border-radius: 10px;
      padding: 5px 10px;
      background: rgba(255,255,255,0.1);
      color: #fff;
    }

    @media (max-width: 768px) {
      .product-container {
        margin: 20px;
        padding: 30px;
      }
    }
  </style>
</head>
<body>

<div class="container product-container">
  <div class="row g-5 align-items-center">
    <?php
      $id = $_GET['id'];
      $query = "SELECT * FROM headphones WHERE id = '$id'";
      $result = mysqli_query($conn, $query);

      if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        echo "
        <div class='col-md-6'>
          <img src='".$row['image']."' alt='".$row['brand']." ".$row['model']."' class='product-image'>
        </div>
        <div class='col-md-6 product-info'>
          <h2>".$row['brand']." ".$row['model']."</h2>
          <p><strong>Type:</strong> ".$row['type']."</p>
          <p><strong>Connectivity:</strong> ".$row['connectivity']."</p>
          <p><strong>Description:</strong><br>".$row['description']."</p>
          <p class='price'>₹".$row['price']."</p>";

          if ($row['stock'] > 0) {
            echo "<span class='in-stock'>In Stock</span>";
          } else {
            echo "<span class='out-stock'>Out of Stock</span>";
          }

          echo "
          <div class='feature-box'>
            <h5 style='color:#00bcd4;'>Product Highlights</h5>
            <ul style='list-style:none; padding:0;'>
              <li>🎧 High-quality immersive sound</li>
              <li>🔋 Long battery life for all-day usage</li>
              <li>📶 Seamless connectivity with modern devices</li>
              <li>🪶 Lightweight & comfortable fit</li>
            </ul>
          </div>

          <form action='addtocart.php' method='POST'>
            <input type='hidden' name='product_id' value='".$row['id']."'>
            <input type='hidden' name='product_type' value='headphones'>
            <div class='quantity-box'>
              <label for='quantity'><strong>Quantity:</strong></label>
              <input type='number' name='quantity' id='quantity' value='1' min='1' required>
            </div>
            <button type='submit' class='btn-cart'>Add to Cart 🛒</button>
          </form>
        </div>";
      } else {
        echo "<div class='text-center text-danger'><h4>Product not found!</h4></div>";
      }
    ?>
  </div>
</div>

<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js'></script>
</body>
</html>
