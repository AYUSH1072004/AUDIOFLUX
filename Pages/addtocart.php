<?php
session_start();
include '../partial/_database.php'; // your DB connection

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id']; // user ID

// Get data from the form
$product_id   = intval($_POST['product_id']);
$product_type = $_POST['product_type']; // 'pet', 'food', or 'headphones'
$quantity     = intval($_POST['quantity']);
$return_url   = $_POST['return_url'] ?? 'index.php';

// Validate product type
$allowed_types = ['pet','food','headphones'];
if(!in_array($product_type, $allowed_types)){
    die("Invalid product type.");
}

// Check if item already in cart for this user
$check_sql = "SELECT * FROM cart 
              WHERE user_id='$user_id' AND product_id='$product_id' AND product_type='$product_type'";
$result = mysqli_query($conn, $check_sql);

if(mysqli_num_rows($result) > 0){
    // Already in cart → update quantity
    $row = mysqli_fetch_assoc($result);
    $new_quantity = $row['quantity'] + $quantity;

    $update_sql = "UPDATE cart SET quantity='$new_quantity' WHERE cart_id='{$row['cart_id']}'";
    mysqli_query($conn, $update_sql);
} else {
    // Not in cart → insert new
    $insert_sql = "INSERT INTO cart (user_id, product_id, product_type, quantity)
                   VALUES ('$user_id', '$product_id', '$product_type', '$quantity')";
    mysqli_query($conn, $insert_sql);
}

// Redirect back to page
header("Location: $return_url");
exit();
