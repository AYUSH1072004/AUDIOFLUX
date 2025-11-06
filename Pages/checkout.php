<?php include 'login_session.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - AudioFlux</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #1e1e2f, #2c2c50);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.checkout-container {
    max-width: 500px;
    width: 100%;
    background: #1f1f2f;
    border-radius: 20px;
    padding: 35px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.5);
    border: 2px solid #ff6f61;
    color: #fff;
    transition: transform 0.3s ease;
}
.checkout-container:hover {
    transform: translateY(-5px);
}

.checkout-title {
    text-align: center;
    font-weight: 700;
    font-size: 1.8rem;
    color: #ff6f61;
    margin-bottom: 30px;
    letter-spacing: 1px;
}

.icon-input {
    position: relative;
    margin-bottom: 20px;
}
.icon-input i {
    position: absolute;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    color: #ff6f61;
    font-size: 1.1rem;
}
.icon-input input {
    width: 100%;
    padding: 12px 15px 12px 45px;
    border-radius: 12px;
    border: 1px solid #ff6f61;
    background: #2a2a45;
    color: #fff;
    transition: all 0.3s ease;
}
.icon-input input::placeholder {
    color: #bbb;
}
.icon-input input:focus {
    border-color: #ff8b75;
    box-shadow: 0 0 10px rgba(255,111,97,0.4);
    outline: none;
}

.btn-petvilla {
    background: linear-gradient(90deg, #ff6f61, #ff8b75);
    color: #fff;
    border: none;
    border-radius: 15px;
    padding: 14px;
    font-weight: 600;
    width: 100%;
    font-size: 1.1rem;
    transition: all 0.3s ease;
}
.btn-petvilla:hover {
    background: linear-gradient(90deg, #ff8b75, #ff6f61);
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(255,111,97,0.5);
}
</style>
</head>
<body>

<div class="checkout-container">
    <h2 class="checkout-title"><i class="fa-solid fa-headphones-simple"></i> Checkout</h2>
    <form action="check.php" method="POST">

        <div class="icon-input">
            <i class="fa-solid fa-phone"></i>
            <input type="text" name="phone" placeholder="Phone" required>
        </div>

        <div class="icon-input">
            <i class="fa-solid fa-location-dot"></i>
            <input type="text" name="address" placeholder="Address" required>
        </div>

        <div class="icon-input">
            <i class="fa-solid fa-city"></i>
            <input type="text" name="city" placeholder="City" required>
        </div>

        <div class="icon-input">
            <i class="fa-solid fa-map"></i>
            <input type="text" name="state" placeholder="State" required>
        </div>

        <div class="icon-input">
            <i class="fa-solid fa-map-pin"></i>
            <input type="text" name="pincode" placeholder="Pincode" required>
        </div>

        <button type="submit" class="btn btn-petvilla">
            <i class="fa-solid fa-cart-shopping"></i> Place Order
        </button>
    </form>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
