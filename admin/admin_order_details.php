<?php
include 'admin_session.php';
include '../partial/_database.php';

$order_id = $_GET['order_id'];

// Get main order info (including address/phone)
$order_query = "SELECT o.*, CONCAT(u.fname, ' ', u.lname) AS customer_name
                FROM orders o
                JOIN users u ON o.user_id = u.user_id
                WHERE o.order_id = '$order_id'";
$order_result = mysqli_query($conn, $order_query);
$order = mysqli_fetch_assoc($order_result);

// Get order items (headphones only)
$query  = "SELECT oi.*, 
                  h.brand AS headphone_brand, 
                  h.model AS headphone_model 
           FROM order_items oi
           LEFT JOIN headphones h ON oi.product_type='headphones' AND oi.product_id=h.id
           WHERE oi.order_id = '$order_id'";
$result = mysqli_query($conn, $query);

// Update status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_status'])) {
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);
    $update_query = "UPDATE orders SET payment_status = '$new_status' WHERE order_id = '$order_id'";
    if (mysqli_query($conn, $update_query)) {
        header("Location: admin_order_details.php?order_id=$order_id&updated=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Details - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background: #0d0d0d;
    color: #fff;
    font-family: 'Quicksand', sans-serif;
}
.container {
    margin-top: 40px;
}
.order-summary {
    background: #111827;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 20px;
    box-shadow: 0 8px 25px rgba(0,212,255,0.2);
}
.order-summary h2 {
    color: #00d4ff;
    margin-bottom: 1rem;
}
.table {
    background: #1a1a1a;
    border-radius: 10px;
}
.table th {
    background: #00d4ff;
    color: #000;
}
.table td, .table th {
    vertical-align: middle;
}
.btn-update {
    background: #00d4ff;
    border: none;
    font-weight: 600;
}
.btn-update:hover {
    background: #0096c7;
}
select.form-select {
    background: #1a1a1a;
    color: #fff;
    border: 1px solid #333;
}
select.form-select:disabled {
    background: #333;
    color: #aaa;
}
.alert-custom {
    margin-bottom: 1rem;
}
</style>
</head>
<body>

<div class="container">

<?php if (isset($_GET['updated'])): ?>
  <div class="alert alert-success alert-dismissible fade show alert-custom" role="alert">
    Order status updated successfully!
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="order-summary">
    <h2>📦 Order Details</h2>
    <p><strong>Order ID:</strong> <?= $order_id ?></p>
    <p><strong>Customer:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($order['phone']) ?></p>
    <p><strong>Address:</strong> <?= htmlspecialchars($order['address'].", ".$order['city'].", ".$order['state']." - ".$order['pincode']) ?></p>
    <p><strong>Total:</strong> ₹<?= $order['total_amount'] ?></p>
    <p><strong>Date:</strong> <?= $order['order_date'] ?></p>
    <p><strong>Status:</strong> <?= ucfirst($order['payment_status']) ?></p>
</div>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-hover text-center">
        <thead>
            <tr>
                <th>Item</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Price per Unit (₹)</th>
                <th>Subtotal (₹)</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $total = 0;
        while ($item = mysqli_fetch_assoc($result)) {
            // Properly show brand and model
            if (!empty($item['headphone_brand']) && !empty($item['headphone_model'])) {
                $product_name = htmlspecialchars($item['headphone_brand'] . ' ' . $item['headphone_model']);
            } elseif (!empty($item['headphone_brand'])) {
                $product_name = htmlspecialchars($item['headphone_brand']);
            } elseif (!empty($item['headphone_model'])) {
                $product_name = htmlspecialchars($item['headphone_model']);
            } else {
                $product_name = "Unknown";
            }

            $product_type = 'headphones';
            $quantity = intval($item['quantity']);
            $price = floatval($item['price']);
            $subtotal = $quantity * $price;
            $total += $subtotal;

            echo "<tr>
                    <td>$product_name</td>
                    <td>$product_type</td>
                    <td>$quantity</td>
                    <td>₹$price</td>
                    <td>₹$subtotal</td>
                  </tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<?php $is_final_status = ($order['payment_status'] === 'paid' || $order['payment_status'] === 'cancelled'); ?>
<form method="POST" class="d-flex justify-content-center mb-5">
    <div class="input-group" style="max-width: 400px;">
        <select name="new_status" class="form-select" <?= $is_final_status ? 'disabled' : '' ?> required>
            <option value="">Select status</option>
            <option value="paid" <?= $order['payment_status']=='paid' ? 'selected' : '' ?>>Paid</option>
            <option value="shipped" <?= $order['payment_status']=='shipped' ? 'selected' : '' ?>>Shipped</option>
            <option value="pending" <?= $order['payment_status']=='pending' ? 'selected' : '' ?>>Pending</option>
            <option value="cancelled" <?= $order['payment_status']=='cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
        <button type="submit" class="btn btn-update" <?= $is_final_status ? 'disabled' : '' ?>>Update</button>
    </div>
</form>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
