<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    .navbar-color {
      background-color: #0d0d0d !important;
    }

    .navbar-brand {
      font-family: "Poppins", sans-serif;
      font-weight: 700;
      color: #fff;
      font-size: 1.5rem;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .navbar-brand img {
      width: 50px;
      transform: rotate(15deg);
    }

    .nav-link {
      font-family: "Poppins", sans-serif;
      font-weight: 500;
      color: #ccc !important;
      transition: 0.3s;
    }

    .nav-link:hover {
      background: linear-gradient(90deg, #ff0057, #00d4ff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      transform: scale(1.05);
    }

    .nav-i i {
      color: #ccc;
      font-size: 1.2rem;
      margin-left: 15px;
      transition: 0.3s;
      cursor: pointer;
    }

    .nav-i i:hover {
      color: #00d4ff;
      transform: scale(1.2);
    }

    .navbar-toggler {
      border-color: #fff;
    }

    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30'
        xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba(255,255,255,0.7)'
        stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%
        3E%3C/svg%3E");
    }
  </style>
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-color">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">
        AudioFlux
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" href="../Pages/index.php">HOME</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../Pages/product-page.php">PRODUCT</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="../Pages/about.php">ABOUT</a>
          </li>
          
          <li class="nav-item">
            <a class="nav-link" href="../Pages/review.php">REVIEWS</a>
          </li>
        </ul>
        <div class="d-flex align-items-center nav-i">
          <a href="../Pages/Cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
          <a href="../Pages/user.php"><i class="fa-solid fa-user"></i></a>
        </div>
      </div>
    </div>
  </nav>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
