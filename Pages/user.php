<?php include 'login_session.php' ?>
<?php include "../partial/_database.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Profile | AudioFlux</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- Animate.css for animations -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet"/>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #0d0d0d;
      color: #fff;
    }
    .profile-header {
      background: linear-gradient(135deg, #ff7f50, #ff6333);
      color: #fff;
      text-align: center;
      padding: 50px 20px;
    }
    .profile-header h1 {
      font-weight: 700;
    }
    .profile-card {
      background: #111;
      border: 2px solid #ff7f50;
      border-radius: 20px;
      box-shadow: 0 0 30px rgba(255,127,80,0.3);
      padding: 30px;
      margin-top: -50px;
      position: relative;
      z-index: 2;
      text-align: center;
      animation: fadeInUp 1s;
    }
    .profile-pic {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      border: 5px solid #ff7f50;
      margin-bottom: 15px;
    }
    .btn-logout, .btn-edit, .btn-back {
      border-radius: 50px;
      padding: 10px 25px;
      font-weight: 600;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    .btn-back {
      background: #6c757d;
      color: #fff;
    }
    .btn-back:hover {
      background: #5a6268;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .btn-edit {
      background: linear-gradient(135deg, #ff7f50, #ff6333);
      color: #fff;
    }
    .btn-edit:hover {
      box-shadow: 0 0 15px rgba(255,127,80,0.5);
      transform: translateY(-2px);
    }
    .btn-logout {
      background: #dc3545;
      color: #fff;
    }
    .btn-logout:hover {
      background: #e55353;
    }
    .order-card {
      background: #1e1e1e;
      border-radius: 15px;
      padding: 20px;
      margin-bottom: 15px;
      border-left: 4px solid #ff7f50;
      box-shadow: 0 0 15px rgba(255,127,80,0.1);
      animation: fadeIn 1s;
    }
    h4 {
      margin-top: 50px;
      color: #ff7f50;
      font-weight: 600;
      margin-bottom: 20px;
    }
    @media (max-width: 768px) {
      .d-flex.flex-column.flex-md-row {
        flex-direction: column !important;
      }
      .d-flex.flex-column.flex-md-row a {
        margin-bottom: 10px;
      }
    }
  </style>
</head>
<body>

  <!-- Profile Header -->
  <div class="profile-header">
    <h1 class="animate__animated animate__fadeInDown">My Profile</h1>
  </div>

  <!-- Profile Card -->
  <div class="container">
    <div class="profile-card">
      <img src="../images/review-user.jpg" alt="User Photo" class="profile-pic">
      <h3><?php echo $_SESSION['user']; ?></h3>
      <p>Name: <?php echo $_SESSION['name'] . ' ' . $_SESSION['sur']; ?></p>
      <p>Email: <?php echo $_SESSION['email']; ?></p>
      <p>Phone: +91 <?php echo $_SESSION['Mno']; ?></p>

      <div class="d-flex flex-column flex-md-row justify-content-center gap-3 mt-4">
        <a href="javascript:history.back()" class="btn btn-back">⬅ Back</a>
        <a href="edit_profile.php" class="btn btn-edit">Edit Profile</a>
        <a href="logout.php" class="btn btn-logout">Logout</a>
      </div>
    </div>

    <!-- Order History -->
    <div class="mt-5">
      <h4>My Orders</h4>
      <?php 
        $user_id = $_SESSION['user_id'];
        $query = "SELECT * FROM orders WHERE user_id ='$user_id' ORDER BY order_date DESC";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) > 0){
          while($row = mysqli_fetch_assoc($result)){
            echo "
            <div class='order-card'>
              <p><strong>Order ID:</strong> ".$row['order_id']."</p>
              <p><strong>Date:</strong> ".$row['order_date']."</p>
              <p><strong>Total:</strong> ₹".$row['total_amount']."</p>
              <p><strong>Status:</strong> ".$row['payment_status']."</p>
            </div>";
          }
        } else {
          echo "<p>You don’t have any orders yet.</p>";
        }
      ?>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
