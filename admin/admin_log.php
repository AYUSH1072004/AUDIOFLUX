<?php
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST") {
    include "../partial/_database.php";

    $user = trim($_POST['user']);
    $pass = trim($_POST['pass']);

    $sql = "SELECT * FROM admins WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if(password_verify($pass, $row['password'])) {
            $_SESSION['log'] = true;
            $_SESSION['admin'] = $user;
            $_SESSION['name'] = $row['name'];
            $_SESSION['email'] = $row['email'];
            header("location:index.php");
            exit;
        } else {
            $error = "Invalid password! Please try again.";
        }
    } else {
        $error = "No account found! Please sign up first.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AudioFlux Admin Login 🎧</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<style>
body {
    background: radial-gradient(circle at top left, #0d0d0d, #1a1a1a);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Poppins', sans-serif;
    color: #fff;
}

.login-card {
    background: #111;
    border: 2px solid #ff7f50;
    border-radius: 20px;
    box-shadow: 0 0 30px rgba(255,127,80,0.3);
    padding: 3rem 2.5rem;
    width: 100%;
    max-width: 450px;
    text-align: center;
    animation: fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.login-card h2 {
    margin-bottom: 1.5rem;
    font-weight: 700;
    color: #ff7f50;
}

.form-control {
    background: #1e1e1e;
    border: 1px solid #ff7f50;
    color: #fff;
    border-radius: 10px;
    padding: 12px;
}

.form-control:focus {
    box-shadow: 0 0 10px #ff7f50;
    border-color: #ff7f50;
    background: #222;
}

.btn-login {
    background: linear-gradient(135deg, #ff7f50, #ff6333);
    border: none;
    border-radius: 10px;
    padding: 12px;
    font-weight: 600;
    transition: 0.3s;
    color: #fff;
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

.alert-custom {
    margin-bottom: 1rem;
}
.form-control {
    background: #1e1e1e;
    border: 1px solid #ff7f50;
    color: #fff; /* Text color inside input */
    border-radius: 10px;
    padding: 12px;
}

.form-control::placeholder {
    color: #ffb08c; /* Lighter placeholder color */
    opacity: 1; /* Ensure placeholder is visible */
}

.form-control:focus {
    box-shadow: 0 0 10px #ff7f50;
    border-color: #ff7f50;
    background: #222;
    color: #fff; /* Keep typed text bright */
}

</style>
</head>
<body>

<div class="login-card">
  <h2>Admin Login</h2>

  <?php if(isset($error)): ?>
    <div class="alert alert-warning alert-dismissible fade show alert-custom" role="alert">
      <strong>Failed:</strong> <?= htmlspecialchars($error) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  <?php endif; ?>

  <form action="" method="post">
    <div class="mb-3 text-start">
      <label for="username" class="form-label">Username</label>
      <input type="text" class="form-control" name="user" id="username" placeholder="Enter username" required>
    </div>
    <div class="mb-3 text-start">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" name="pass" id="password" placeholder="Enter password" required>
    </div>
    <div class="d-grid mt-3">
      <button type="submit" class="btn btn-login">Login</button>
    </div>
  </form>

  <div class="signup-link">
    Don't have an account? <a href="admin_sign.php">Sign up</a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
