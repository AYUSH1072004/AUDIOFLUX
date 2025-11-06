<?php
include 'admin_session.php';
include "../partial/_database.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orders - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="//cdn.datatables.net/2.3.0/css/dataTables.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.js" crossorigin="anonymous"></script>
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
#sidebar {
    width: 240px;
    background: linear-gradient(160deg, #1b1b2f, #0f3460);
    color: #eee;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 2rem 1rem;
}
#sidebar h3 {
    font-size: 1.8rem;
    margin-bottom: 3rem;
    color: #00d4ff;
}
.nav-link {
    color: #eee;
    padding: 0.75rem 1rem;
    border-radius: 50px;
    display: flex;
    align-items: center;
    width: 100%;
    transition: all 0.3s ease;
}
.nav-link i {
    margin-right: 1rem;
}
.nav-link:hover {
    background: #00d4ff;
    color: #000;
    transform: translateX(8px);
}
.container-fluid {
    flex: 1;
    padding: 3rem 2rem;
}
.table {
    background: #1a1a1a;
    border-radius: 10px;
}
.table thead {
    background: #00d4ff;
    color: #000;
}
.table tbody tr:hover {
    background: #111827;
}
.btn-view {
    background: #00d4ff;
    border: none;
    color: #000;
}
.btn-view:hover {
    background: #0096c7;
    color: #fff;
}
.badge-status {
    font-weight: 600;
}
.badge-paid { background: #28a745; }
.badge-shipped { background: #17a2b8; color: #000; }
.badge-pending { background: #ffc107; color: #000; }
.badge-cancelled { background: #dc3545; }
@media (max-width: 768px) {
    #wrapper {
        flex-direction: column;
    }
    #sidebar {
        flex-direction: row;
        width: 100%;
        justify-content: space-around;
    }
    #sidebar h3 {
        display: none;
    }
}
</style>
</head>
<body>
<div id="wrapper">
    <!-- Sidebar -->
<?php include 'admin_sidebar.php'; ?>

    <!-- Page Content -->
    <div class="container-fluid">
        <h2 class="mb-4">📋 All Orders</h2>
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="myTable">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Total (₹)</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $query = "SELECT o.*, CONCAT(u.fname,' ',u.lname) AS customer_name 
                          FROM orders o
                          JOIN users u ON o.user_id = u.user_id
                          ORDER BY o.order_date DESC";
                $result = mysqli_query($conn,$query);
                while($order = mysqli_fetch_assoc($result)) {
                    $status_badge = match($order['payment_status']) {
                        'paid' => 'badge badge-paid',
                        'shipped' => 'badge badge-shipped',
                        'pending' => 'badge badge-pending',
                        'cancelled' => 'badge badge-cancelled',
                        default => 'badge bg-secondary'
                    };
                    echo "<tr>
                        <td>{$order['order_id']}</td>
                        <td>{$order['customer_name']}</td>
                        <td>{$order['phone']}</td>
                        <td>{$order['address']}, {$order['city']}, {$order['state']} - {$order['pincode']}</td>
                        <td>₹{$order['total_amount']}</td>
                        <td>{$order['order_date']}</td>
                        <td><span class='badge {$status_badge}'>".ucfirst($order['payment_status'])."</span></td>
                        <td><a href='admin_order_details.php?order_id={$order['order_id']}' class='btn btn-view btn-sm'>View</a></td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="//cdn.datatables.net/2.3.0/js/dataTables.min.js"></script>
<script>
    let table = new DataTable('#myTable');
</script>
</body>
</html>
