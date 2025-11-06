<?php 
include 'admin_session.php';
include "../partial/_database.php";

// Fetch all users
$userQuery = "SELECT * FROM users ORDER BY user_id DESC";
$result = mysqli_query($conn, $userQuery);
$totalUsers = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>AudioFlux Admin - Users</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="//cdn.datatables.net/2.3.0/css/dataTables.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.js" crossorigin="anonymous"></script>

<style>
body {
    font-family: 'Quicksand', sans-serif;
    background: #f4f6f8;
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
    color: #f8b400;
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
    background: #00adb5;
    transform: translateX(8px);
}
.logout {
    margin-top: auto;
    background: #e94560;
}
.logout:hover {
    background: #d63447;
}
.container-fluid {
    flex: 1;
    padding: 4rem;
}
.card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}
.card:hover {
    transform: translateY(-10px);
}
.table thead {
    background-color: #343a40;
    color: #fff;
}
.table tbody tr:hover {
    background-color: #e0f7fa;
}
.btn {
    border-radius: 20px;
}
.action-btns button {
    margin-right: 5px;
}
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
        <h2 class="mb-4">👥 All Users (Total: <?= $totalUsers ?>)</h2>
        <div class="table-responsive card p-3">
            <table class="table table-striped align-middle" id="usersTable">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Mobile No</th>
                        <th>Username</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $user['user_id'] ?></td>
                        <td><?= $user['fname'] ?></td>
                        <td><?= $user['lname'] ?></td>
                        <td><?= $user['email'] ?></td>
                        <td><?= $user['Mno'] ?></td>
                        <td><?= $user['username'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="//cdn.datatables.net/2.3.0/js/dataTables.min.js"></script>
<script>
    let table = new DataTable('#usersTable');
</script>
</body>
</html>
