<?php
include 'admin_session.php';
include '../partial/_database.php';

if (!isset($_GET['id'])) {
    header("Location: admin_Product.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM headphones WHERE id = $id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brand       = $_POST['brand'];
    $model       = $_POST['model'];
    $type        = $_POST['type'];
    $connectivity= $_POST['connectivity'];
    $stock       = $_POST['stock'];
    $price       = $_POST['price'];
    $description = $_POST['description'];

    if ($_FILES['image']['name']) {
        $image = $_FILES['image'];
        $target_dir = "../Products/";
        $target_file = $target_dir . basename($image["name"]);
        move_uploaded_file($image["tmp_name"], $target_file);

        // Delete old image if exists
        if (!empty($product['image']) && file_exists($product['image'])) {
            unlink($product['image']);
        }

        $image_query = "`image` = '$target_file',";
    } else {
        $image_query = "";
    }

    $update_sql = "UPDATE headphones SET 
        $image_query
        `brand` = '$brand',
        `model` = '$model',
        `type` = '$type',
        `connectivity` = '$connectivity',
        `stock` = '$stock',
        `price` = '$price',
        `description` = '$description'
        WHERE id = $id";

    mysqli_query($conn, $update_sql);
    header("Location: admin_Product.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Edit Headphone - AudioFlux Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      font-family: 'Poppins', sans-serif;
      color: #fff;
    }

    .edit-container {
      max-width: 650px;
      margin: 50px auto;
      background: #ffffff;
      color: #333;
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }

    .form-label {
      font-weight: 600;
      color: #0f3460;
    }

    .form-control, .form-select {
      border-radius: 10px;
      border: 1px solid #dcdcdc;
    }

    .form-control:focus, .form-select:focus {
      border-color: #ff7f50;
      box-shadow: 0 0 10px rgba(255,127,80,0.3);
    }

    h4 {
      font-weight: 700;
      color: #ff7f50;
      text-align: center;
    }

    .btn-update {
      background: #ff7f50;
      border: none;
      color: white;
      font-weight: 600;
      border-radius: 10px;
      transition: 0.3s;
    }

    .btn-update:hover {
      background: #ff6333;
      transform: translateY(-2px);
    }

    img {
      border-radius: 10px;
      border: 1px solid #ddd;
    }

    @media (max-width: 576px) {
      .edit-container {
        margin: 20px;
        padding: 20px;
      }
    }
  </style>
</head>
<body>

  <div class="edit-container">
    <form action="" method="POST" enctype="multipart/form-data">
      <h4 class="mb-4">🎧 Edit Headphone Details</h4>

      <div class="mb-3 text-center">
        <label class="form-label">Current Image</label><br>
        <img src="<?= $product['image'] ?>" width="150" height="auto" alt="Headphone Image">
      </div>

      <div class="mb-3">
        <label class="form-label">Change Image (optional)</label>
        <input type="file" name="image" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Brand</label>
        <input type="text" name="brand" class="form-control" value="<?= $product['brand'] ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Model</label>
        <input type="text" name="model" class="form-control" value="<?= $product['model'] ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Type</label>
        <select name="type" class="form-select" required>
          <option value="Over-ear" <?= $product['type'] == 'Over-ear' ? 'selected' : '' ?>>Over-ear</option>
          <option value="On-ear" <?= $product['type'] == 'On-ear' ? 'selected' : '' ?>>On-ear</option>
          <option value="In-ear" <?= $product['type'] == 'In-ear' ? 'selected' : '' ?>>In-ear</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Connectivity</label>
        <select name="connectivity" class="form-select" required>
          <option value="Wired" <?= $product['connectivity'] == 'Wired' ? 'selected' : '' ?>>Wired</option>
          <option value="Wireless" <?= $product['connectivity'] == 'Wireless' ? 'selected' : '' ?>>Wireless</option>
          <option value="Bluetooth" <?= $product['connectivity'] == 'Bluetooth' ? 'selected' : '' ?>>Bluetooth</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Price (₹)</label>
        <input type="number" name="price" class="form-control" value="<?= $product['price'] ?>" step="0.01" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="4" required><?= $product['description'] ?></textarea>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-update btn-lg">💾 Update Headphone</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
