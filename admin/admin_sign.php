<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
    include "../partial/_database.php";

    $fname = $_POST['fname']; 
    $email = $_POST['email'];
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Check if username already exists
    $exsql = "SELECT * FROM admins WHERE username='$user'";
    $result2 = mysqli_query($conn,$exsql);
    $num2 = mysqli_num_rows($result2);

    if($num2 > 0) {
        echo "<div class='alert alert-warning text-center mt-3'>Username already exists!</div>";
    } else {
        $hash = password_hash($pass,PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (`name`, `email`, `username`, `password`, `created_at`) 
                VALUES ('$fname', '$email', '$user', '$hash', current_timestamp())";
        $result = mysqli_query($conn,$sql);
        if($result) {
            header("location:admin_log.php");
            exit;
        } else {
            echo "<div class='alert alert-danger text-center mt-3'>Registration failed!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>AudioFlux Admin Register</title>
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

.signup-card {
    background: #111;
    border: 2px solid #ff7f50;
    border-radius: 20px;
    box-shadow: 0 0 30px rgba(255,127,80,0.3);
    padding: 2.5rem;
    width: 100%;
    max-width: 450px;
    text-align: center;
    animation: fadeIn 1s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

.signup-card h2 {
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

.btn-primary {
    background: linear-gradient(135deg, #ff7f50, #ff6333);
    border: none;
    border-radius: 10px;
    padding: 12px;
    font-weight: 600;
    transition: 0.3s;
    color: #fff;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 0 15px rgba(255, 127, 80, 0.5);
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

<div class="signup-card">
    <h2>Create Admin Account</h2>
    <form action="admin_sign.php" method="post">
        <div class="mb-3 text-start">
            <label for="firstName" class="form-label">Full Name</label>
            <input type="text" class="form-control" name="fname" id="firstName" placeholder="Enter full name" required>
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
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="pass" placeholder="Enter password" required>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Sign Up</button>
        </div>
    </form>
    <div class="login-link">
        Already have an account? <a href="admin_log.php">Login</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
