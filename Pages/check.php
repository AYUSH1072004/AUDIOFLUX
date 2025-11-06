<?php
session_start();
include 'login_session.php';
include "../partial/_database.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION['user_id'];

    // Get address info from checkout form
    $phone   = $_POST['phone'];
    $address = $_POST['address'];
    $city    = $_POST['city'];
    $state   = $_POST['state'];
    $pincode = $_POST['pincode'];

    // Get cart items
    $cart_query = "SELECT * FROM cart WHERE user_id='$user_id'";
    $cart_result = mysqli_query($conn, $cart_query);

    if(mysqli_num_rows($cart_result) == 0){
        die("Your cart is empty.");
    }

    $total_amount = 0;
    $cart_items = [];

    // Loop through cart to calculate total
    while ($row = mysqli_fetch_assoc($cart_result)) {
        $cart_items[] = $row;
        $product_id = intval($row['product_id']);
        $quantity = intval($row['quantity']);
        $product_type = $row['product_type']; // this must be 'headphones'

        // Fetch price from headphones table
        $price_query = "SELECT price FROM headphones WHERE id='$product_id'";
        $price_result = mysqli_query($conn, $price_query);
        $price = floatval(mysqli_fetch_assoc($price_result)['price']);

        $subtotal = $price * $quantity;
        $total_amount += $subtotal;
    }

    // Insert order
    $insert_order = "INSERT INTO orders 
        (user_id, order_date, total_amount, payment_status, phone, address, city, state, pincode) 
        VALUES ('$user_id', NOW(), '$total_amount', 'pending', '$phone', '$address', '$city', '$state', '$pincode')";

    if (!mysqli_query($conn, $insert_order)) {
        die("Order insert failed: " . mysqli_error($conn));
    }

    $order_id = mysqli_insert_id($conn);

    // Insert order items
    foreach ($cart_items as $item) {
        $product_id = intval($item['product_id']);
        $quantity = intval($item['quantity']);
        $product_type = $item['product_type']; // <-- guaranteed 'headphones'

        // Fetch price again
        $price_query = "SELECT price FROM headphones WHERE id='$product_id'";
        $price_result = mysqli_query($conn, $price_query);
        $price = floatval(mysqli_fetch_assoc($price_result)['price']);

        $insert_item = "INSERT INTO order_items 
            (order_id, product_id, product_type, quantity, price)
            VALUES ('$order_id', '$product_id', '$product_type', '$quantity', '$price')";
        mysqli_query($conn, $insert_item);
    }

    // Clear cart
    mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id'");

    // Redirect to success page
    header("Location:index.php?order=success");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout</title>
</head>
<body>
    
<form action="check.php" method="POST">
    <input type="text" name="phone" placeholder="Phone" required>
    <input type="text" name="address" placeholder="Address" required>
    <input type="text" name="city" placeholder="City" required>
    <input type="text" name="state" placeholder="State" required>
    <input type="text" name="pincode" placeholder="Pincode" required>
    <button type="submit">Place Order</button>
</form>

</body>
</html>
