<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include "../partial/_database.php";

    $user = $_POST['user'];
    $pass = $_POST['pass'];

    $sql = "SELECT * FROM users WHERE username='$user'";
    $result = mysqli_query($conn, $sql);
    $num = mysqli_num_rows($result);

    if ($num == 1) {
        while ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($pass, $row['password'])) {
                session_start();
                $_SESSION['login'] = true;
                $_SESSION['user'] = $user;
                $_SESSION['name'] = $row['fname'];
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['sur'] = $row['lname'];
                $_SESSION['email'] = $row['email'];
                $_SESSION['Mno'] = $row['Mno'];

                header("location:index.php");
                exit;
            } else {
                alert2();
            }
        }
    } else {
        alert();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login - AudioFlux</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet"/>

  <style>
    body {
      background: radial-gradient(circle at 30% 20%, #1a1a1a, #000);
      color: #fff;
      font-family: 'Poppins', sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-card {
      background: #111;
      border: 2px solid #ff7f50;
      border-radius: 20px;
      padding: 40px;
      max-width: 450px;
      width: 100%;
      text-align: center;
      box-shadow: 0 0 30px rgba(255, 127, 80, 0.3);
      animation: fadeIn 1s ease-in-out;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-10px);}
      to {opacity: 1; transform: translateY(0);}
    }

    h2 {
      color: #ff7f50;
      font-weight: 700;
      margin-bottom: 1.5rem;
      letter-spacing: 1px;
    }

    .form-control {
      background: #1e1e1e;
      border: 1px solid #ff7f50;
      color: #fff !important;
      border-radius: 10px;
      padding: 12px;
    }

    .form-control::placeholder {
      color: #aaa;
      opacity: 0.8;
    }

    .form-control:focus {
      box-shadow: 0 0 10px #ff7f50;
      border-color: #ff7f50;
      background: #222;
      color: #fff;
    }

    .btn-login {
      background: linear-gradient(135deg, #ff7f50, #ff6333);
      border: none;
      border-radius: 10px;
      padding: 12px;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-login:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 15px rgba(255, 127, 80, 0.5);
    }

    .signup-link {
      margin-top: 1rem;
      font-size: 0.95rem;
    }

    .signup-link a {
      color: #ff7f50;
      text-decoration: none;
      font-weight: 500;
    }

    .signup-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h2>Welcome Back to <span style="color:#fff;">AudioFlux</span></h2>

    <form action="login.php" method="post">
      <div class="mb-3 text-start">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" name="user" placeholder="Enter your username" required>
      </div>

      <div class="mb-3 text-start">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" name="pass" placeholder="Enter your password" required>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-login text-white">Login</button>
      </div>
    </form>

    <div class="signup-link">
      Don’t have an account? <a href="register.php">Sign up now</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
function alert() {
  echo "
  <div class='alert alert-warning alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3' role='alert'>
    <strong>Failed:</strong> Account not found. Please sign up first.
    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
  </div>";
}

function alert2() {
  echo "
  <div class='alert alert-danger alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3' role='alert'>
    <strong>Invalid Password:</strong> Please try again.
    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
  </div>";
}
?>
