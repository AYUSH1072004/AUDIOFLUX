<?php include 'admin_session.php'; ?>
<?php include "../partial/_database.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AudioFlux Admin Dashboard 🎧</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&display=swap" rel="stylesheet" />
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
      transition: transform 0.3s ease-in-out;
      z-index: 1050;
    }

    #sidebar h3 {
      margin-bottom: 2rem;
      color: #00d4ff;
      text-align: center;
    }

    #sidebar ul {
      list-style: none;
      padding: 0;
      width: 100%;
    }

    #sidebar ul li {
      margin-bottom: 1rem;
      width: 100%;
    }

    #sidebar ul li a {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #fff;
      text-decoration: none;
      padding: 8px 12px;
      border-radius: 8px;
      transition: 0.3s;
    }

    #sidebar ul li a:hover, #sidebar ul li a.active {
      background: #00d4ff;
      color: #000;
    }

    #sidebar ul li a i {
      font-size: 1.2rem;
    }

    /* Container */
    .container-fluid {
      flex: 1;
      padding: 2rem;
    }

    /* Cards */
    .card {
      background: #1a1a1a;
      border-radius: 12px;
      text-align: center;
      padding: 30px 15px;
      box-shadow: 0 4px 12px rgba(0,212,255,0.3);
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(0,212,255,0.5);
    }

    .card h5 {
      color: #00d4ff;
      margin-bottom: 10px;
    }

    .card p {
      font-size: 2rem;
      margin: 0;
      color: #fff;
    }

    /* Sidebar toggle for mobile */
    .sidebar-toggle {
      display: none;
      border-radius: 8px;
      padding: 6px 10px;
      background: #111827;
      color: #fff;
      border: none;
    }

    #overlay {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.45);
      opacity: 0;
      visibility: hidden;
      transition: 0.25s;
      z-index: 1040;
    }

    @media (max-width: 767.98px) {
      .sidebar-toggle { display: inline-block; }
      #sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        transform: translateX(-100%);
      }
      #sidebar.open {
        transform: translateX(0);
        box-shadow: 0 8px 30px rgba(0,0,0,0.3);
      }
      #overlay.active {
        opacity: 1;
        visibility: visible;
      }
    }
  </style>
</head>
<body>

<div id="wrapper">
  <div id="overlay"></div>

  <!-- Sidebar -->
  <?php include 'admin_sidebar.php'; ?>


  <!-- Main Content -->
  <div class="container-fluid">
    <button id="sidebarToggle" class="btn sidebar-toggle d-md-none mb-3">
      <i class="bi bi-list fs-3"></i>
    </button>

    <h2>Welcome, <?= $_SESSION['name']; ?> 🎧</h2>

    <div class="row g-4 mt-4">
      <div class="col-md-3">
        <a href="admin_order.php">
          <div class="card">
            <h5>Orders</h5>
            <p><?php $res1 = mysqli_query($conn, "SELECT * FROM orders"); echo mysqli_num_rows($res1); ?></p>
          </div>
        </a>
      </div>
      <div class="col-md-3">
        <a href="admin_users.php">
          <div class="card">
            <h5>Users</h5>
            <p><?php $res2 = mysqli_query($conn, "SELECT * FROM users"); echo mysqli_num_rows($res2); ?></p>
          </div>
        </a>
      </div>
      <div class="col-md-3">
        <a href="admin_Product.php">
          <div class="card">
            <h5>Products</h5>
            <p><?php $res3 = mysqli_query($conn, "SELECT * FROM headphones"); echo mysqli_num_rows($res3); ?></p>
          </div>
        </a>
      </div>
      <div class="col-md-3">
  
          <div class="card">
            <h5>Admins</h5>
            <p><?php $res4 = mysqli_query($conn, "SELECT * FROM admins"); echo mysqli_num_rows($res4); ?></p>
          </div>
      
      </div>
    </div>
  </div>
</div>

<script>
(function() {
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.getElementById('sidebarToggle');
  const overlay = document.getElementById('overlay');

  function openSidebar() {
    sidebar.classList.add('open');
    overlay.classList.add('active');
    document.body.classList.add('no-scroll');
  }

  function closeSidebar() {
    sidebar.classList.remove('open');
    overlay.classList.remove('active');
    document.body.classList.remove('no-scroll');
  }

  toggleBtn?.addEventListener('click', e => {
    e.stopPropagation();
    sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
  });

  overlay?.addEventListener('click', closeSidebar);

  window.addEventListener('resize', () => {
    if (window.innerWidth >= 768) {
      sidebar.classList.remove('open');
      overlay.classList.remove('active');
      document.body.classList.remove('no-scroll');
    }
  });
})();
</script>

</body>
</html>
