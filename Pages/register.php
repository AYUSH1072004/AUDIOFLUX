<?php
if($_SERVER["REQUEST_METHOD"] == "POST")
{
  include "../partial/_database.php";

  $fname = $_POST['fname']; 
  $lname = $_POST['lname']; 
  $email = $_POST['email'];
  $user  = $_POST['user'];
  $mno   = $_POST['mobile'];
  $pass  = $_POST['pass'];

  // Check if username already exists
  $exsql = "SELECT * FROM users WHERE username='$user'";
  $result2 = mysqli_query($conn, $exsql);
  $num2 = mysqli_num_rows($result2);

  if($num2 > 0) {
    alert3();
  } else {
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (`fname`, `lname`, `email`, `Mno`, `password`, `username`) 
            VALUES ('$fname', '$lname', '$email', '$mno', '$hash', '$user')";
    $result = mysqli_query($conn, $sql);
    header("location: login.php");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>AUDIOFLUX | Create Account</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      background: radial-gradient(circle at top left, #1a1a1a, #000);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
      color: #fff;
    }
    .signup-card {
      background: #111;
      border: 2px solid #ff7f50;
      border-radius: 20px;
      padding: 2.5rem;
      width: 100%;
      max-width: 500px;
      text-align: center;
      box-shadow: 0 0 30px rgba(255,127,80,0.3);
      animation: fadeIn 1s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    h2 {
      margin-bottom: 1.5rem;
      font-weight: 700;
      color: #ff7f50;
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
    .form-label {
      color: #bbb;
    }
    .btn-primary {
      background: linear-gradient(135deg, #ff7f50, #ff6333);
      border: none;
      font-weight: 600;
      transition: 0.3s;
      border-radius: 10px;
      padding: 12px;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 15px rgba(255,127,80,0.5);
    }
    .login-link {
      margin-top: 1rem;
      font-size: 0.95rem;
    }
    .login-link a {
      color: #ff7f50;
      text-decoration: none;
      font-weight: 500;
    }
    .login-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="signup-card">
    <h2>Create Your AUDIOFLUX Account</h2>
    <form action="register.php" method="post">
      <div class="mb-3 text-start">
        <label for="firstName" class="form-label">First Name</label>
        <input type="text" class="form-control" name="fname" id="firstName" placeholder="Enter first name" required>
      </div>
      <div class="mb-3 text-start">
        <label for="lastName" class="form-label">Last Name</label>
        <input type="text" class="form-control" name="lname" id="lastName" placeholder="Enter last name" required>
      </div>
      <div class="mb-3 text-start">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control" name="email" id="email" placeholder="Enter email" required>
      </div>
      <div class="mb-3 text-start">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="user" placeholder="Choose username" required>
      </div>
      <div class="mb-3 text-start">
        <label for="mobile" class="form-label">Mobile Number</label>
        <input type="tel" class="form-control" id="mobile" name="mobile" placeholder="Enter mobile number" required>
      </div>
      <div class="mb-3 text-start">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="pass" placeholder="Enter password" required>
      </div>
      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Sign Up</button>
      </div>
    </form>
    <div class="login-link">
      Already have an account? <a href="login.php">Login</a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
function alert3() {
  echo "<div class='alert alert-warning alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3' role='alert'>
          <strong>Username Taken!</strong> Please choose a different username.
          <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
}
?>
