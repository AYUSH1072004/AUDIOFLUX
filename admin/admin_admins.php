<?php include 'admin_session.php'; ?>
<?php
include "../partial/_database.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AudioFlux Admin Profile 🎧</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  body {
    font-family: 'Quicksand', sans-serif;
    background: #0d0d0d;
    color: #fff;
  }

  #wrapper {
    display: flex;
    min-height: 100vh;
  }

  /* Sidebar */
  #sidebar {
    width: 220px;
    background: linear-gradient(160deg, #111827, #1b1b2f);
    color: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem 1rem;
  }

  #sidebar h3 {
    font-size: 1.8rem;
    margin-bottom: 3rem;
    color: #00d4ff;
    text-align: center;
  }

  .nav-link {
    color: #eee;
    padding: 0.75rem 1rem;
    border-radius: 50px;
    display: flex;
    align-items: center;
    width: 100%;
    transition: all 0.3s ease;
  }

  .nav-link i {
    margin-right: 1rem;
  }

  .nav-link:hover, .nav-link.active {
    background: #00d4ff;
    color: #000;
  }

  .logout {
    margin-top: auto;
    background: #e94560;
  }

  .container-fluid {
    flex: 1;
    padding: 4rem;
  }

  /* Profile Section */
  .profile-section {
    background: #1a1a1a;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,212,255,0.2);
    padding: 40px 60px;
    text-align: center;
    transition: transform 0.3s ease;
  }

  .profile-section:hover {
    transform: translateY(-3px);
  }

  .profile-avatar {
    border-radius: 50%;
    border: 5px solid #00d4ff;
    width: 150px;
    height: 150px;
    object-fit: cover;
  }

  .profile-name {
    font-weight: 700;
    font-size: 2rem;
    margin-top: 15px;
  }

  .profile-role {
    color: #00d4ff;
    font-weight: 600;
    font-size: 1.1rem;
  }

  .profile-list {
    margin-top: 30px;
  }

  .profile-list li {
    padding: 15px 0;
    border-bottom: 1px solid #333;
    font-size: 1.1rem;
  }

  .btn-edit, .btn-logout {
    border-radius: 50px;
    padding: 8px 25px;
    font-weight: 600;
  }

  .btn-edit {
    background: #00d4ff;
    color: #000;
  }

  .btn-edit:hover {
    background: #0096c7;
  }

  .btn-logout {
    background: #e94560;
    color: #fff;
  }

  .btn-logout:hover {
    background: #d63447;
  }

  @media (max-width: 768px) {
    .profile-section {
      padding: 30px 20px;
    }

    .profile-avatar {
      width: 120px;
      height: 120px;
    }

    .profile-name {
      font-size: 1.7rem;
    }

    #wrapper {
      flex-direction: column;
    }

    #sidebar {
      flex-direction: row;
      width: 100%;
      justify-content: space-around;
    }

    #sidebar h3 { display: none; }
  }
</style>
</head>
<body>

<div id="wrapper">
  <!-- Sidebar -->
  <?php include 'admin_sidebar.php'; ?>


  <!-- Main Content -->
  <div class="container-fluid py-5">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="profile-section">
          <?php
          $query = "SELECT * FROM admins WHERE username = '".$_SESSION['admin']."'";
          $result = mysqli_query($conn,$query);
          $row = mysqli_fetch_assoc($result);
          $name = $row['name'];
          $role = "Administrator";
          ?>
          <img src="https://ui-avatars.com/api/?name=<?= urlencode($name) ?>&background=00d4ff&color=000&size=256&rounded=true"
               alt="Admin Avatar" class="profile-avatar mb-4">
          <h2 class="profile-name"><?= htmlspecialchars($name) ?></h2>
          <p class="profile-role"><?= $role ?></p>

          <ul class="list-unstyled profile-list mx-auto" style="max-width: 500px;">
            <li><strong>ID:</strong> <?= $row['id'] ?></li>
            <li><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></li>
            <li><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></li>
            <li><strong>Username:</strong> <?= htmlspecialchars($row['username']) ?></li>
            <li><strong>Joined:</strong> <?= $row['created_at'] ?></li>
          </ul>

          <div class="d-flex flex-column flex-md-row justify-content-center gap-3 mt-4">
            <a href="admin_logout.php" class="btn btn-logout">Logout</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
