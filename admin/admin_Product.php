<?php
include 'admin_session.php';
include "../partial/_database.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $product_image = $_FILES['product-image'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $type = $_POST['type'];
    $connectivity = $_POST['connectivity'];
    $stock = $_POST['stock'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    $target_dir = "../Products/"; 
    $target_file = $target_dir.($product_image["name"]);

    if(move_uploaded_file($product_image['tmp_name'],$target_file)){
       $sql = "INSERT INTO headphones (`image`, `brand`, `model`, `type`, `connectivity`, `stock`, `price`, `description`) 
               VALUES ('$target_file','$brand','$model','$type','$connectivity','$stock','$price','$description')";
       $result = mysqli_query($conn,$sql);
    } else {
        echo "<div class='alert alert-danger'>Image not uploaded!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AudioFlux Admin - Products</title>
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
.nav-link i { margin-right: 1rem; }
.nav-link:hover { background: #00d4ff; color: #000; transform: translateX(8px); }
.container-fluid { flex: 1; padding: 3rem; }
.card { background: #1a1a1a; border-radius: 15px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.3); }
.table { background: #1a1a1a; border-radius: 10px; }
.table thead { background: #00d4ff; color: #000; }
.table tbody tr:hover { background: #111827; }
.btn-upload { background: #00d4ff; border: none; color: #000; }
.btn-upload:hover { background: #0096c7; color: #fff; }
.btn-action { margin: 0 5px; }
@media (max-width:768px) {
    #wrapper { flex-direction: column; }
    #sidebar { flex-direction: row; width: 100%; justify-content: space-around; }
    #sidebar h3 { display: none; }
}


<style>
body {
    font-family: 'Quicksand', sans-serif;
    background: #0d0d0d;
    color: #fff;
}
#wrapper { display: flex; min-height: 100vh; }
/* Sidebar included as before */
#sidebar { width: 240px; background: linear-gradient(160deg, #1b1b2f, #0f3460); color: #eee; display: flex; flex-direction: column; align-items: center; padding: 2rem 1rem; }
#sidebar h3 { font-size: 1.8rem; margin-bottom: 3rem; color: #00d4ff; }
.nav-link { color: #eee; padding: 0.75rem 1rem; border-radius: 50px; display: flex; align-items: center; width: 100%; transition: all 0.3s ease; }
.nav-link i { margin-right: 1rem; }
.nav-link:hover { background: #00d4ff; color: #000; transform: translateX(8px); }

.container-fluid { flex: 1; padding: 3rem; }
.card { background: #1a1a1a; border-radius: 15px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.3); }

.form-label { color: #fff; font-weight: 500; }
.form-control, .form-select, textarea { 
    background: #111827; 
    color: #fff; 
    border: 1px solid #333; 
}
.form-control::placeholder, .form-select option { color: #aaa; }

.table { background: #1a1a1a; border-radius: 10px; }
.table thead { background: #00d4ff; color: #000; }
.table tbody tr:hover { background: #111827; }
.btn-upload { background: #00d4ff; border: none; color: #000; }
.btn-upload:hover { background: #0096c7; color: #fff; }
.btn-action { margin: 0 5px; }

@media (max-width:768px) {
    #wrapper { flex-direction: column; }
    #sidebar { flex-direction: row; width: 100%; justify-content: space-around; }
    #sidebar h3 { display: none; }
}
</style>

</style>
</head>
<body>
<div id="wrapper">
    <!-- Sidebar -->
    <?php include 'admin_sidebar.php'; ?>


    <!-- Page Content -->
    <div class="container-fluid">
        <div class="card">
            <h4 class="mb-3 text-info">Upload New Headphone</h4>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3"><label class="form-label">Product Image</label>
                <input type="file" name="product-image" class="form-control" required></div>

                <div class="mb-3"><label class="form-label">Brand</label>
                <input type="text" name="brand" class="form-control" required></div>

                <div class="mb-3"><label class="form-label">Model</label>
                <input type="text" name="model" class="form-control" required></div>

                <div class="mb-3"><label class="form-label">Type</label>
                <select name="type" class="form-select" required>
                    <option value="">Select Type</option>
                    <option value="Over-ear">Over-ear</option>
                    <option value="On-ear">On-ear</option>
                    <option value="In-ear">In-ear</option>
                </select></div>

                <div class="mb-3"><label class="form-label">Connectivity</label>
                <select name="connectivity" class="form-select" required>
                    <option value="">Select</option>
                    <option value="Wired">Wired</option>
                    <option value="Wireless">Wireless</option>
                    <option value="Bluetooth">Bluetooth</option>
                </select></div>

                <div class="mb-3"><label class="form-label">Stock</label>
                <input type="number" name="stock" class="form-control" required></div>

                <div class="mb-3"><label class="form-label">Price (INR)</label>
                <input type="number" name="price" class="form-control" required></div>

                <div class="mb-3"><label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" required></textarea></div>

                <button type="submit" class="btn btn-upload">Upload Product</button>
            </form>
        </div>

        <div class="card">
            <h4 class="mb-3 text-info">Uploaded Headphones</h4>
            <div class="table-responsive">
                <table class="table table-bordered text-center" id="myTable">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Brand</th>
                            <th>Model</th>
                            <th>Type</th>
                            <th>Connectivity</th>
                            <th>Stock</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM headphones";
                        $result = mysqli_query($conn,$query);
                        while($row = mysqli_fetch_assoc($result)){
                            echo "<tr>
                                <td><img src='".$row['image']."' width='100px'></td>
                                <td>".$row['brand']."</td>
                                <td>".$row['model']."</td>
                                <td>".$row['type']."</td>
                                <td>".$row['connectivity']."</td>
                                <td>".$row['stock']."</td>
                                <td>₹".$row['price']."</td>
                                <td>
                                    <a href='edit_product.php?id=".$row['id']."' class='btn btn-warning btn-sm btn-action'><i class='fa fa-edit'></i></a>
                                    <a href='delete_product.php?id=".$row['id']."' class='btn btn-danger btn-sm btn-action' onclick='return confirm(\"Are you sure?\");'><i class='fa fa-trash'></i></a>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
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
