<?php 
include 'login_session.php'; 
include '../partial/_database.php'; 

// Handle category filter and pagination
$filterCategory = isset($_GET['category']) ? $_GET['category'] : 'all';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;

$limit = 6;
$offset = ($page - 1) * $limit;

// Normalize category for filtering
$filterCategoryLower = strtolower($filterCategory);

// Prepare query
if ($filterCategory !== 'all') {
    $stmt = $conn->prepare("SELECT * FROM headphones WHERE LOWER(`type`) = ? LIMIT ? OFFSET ?");
    $stmt->bind_param("sii", $filterCategoryLower, $limit, $offset);

    $countStmt = $conn->prepare("SELECT COUNT(*) as total FROM headphones WHERE LOWER(`type`) = ?");
    $countStmt->bind_param("s", $filterCategoryLower);
} else {
    $stmt = $conn->prepare("SELECT * FROM headphones LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);

    $countStmt = $conn->prepare("SELECT COUNT(*) as total FROM headphones");
}

// Execute both
$stmt->execute();
$result1 = $stmt->get_result();

$countStmt->execute();
$totalItems = $countStmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalItems / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AudioFlux 🎧 | Shop Headphones</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body { 
    font-family: 'Poppins', sans-serif; 
    background: #0d0d0d; 
    color: #fff; 
}
.hero { 
    background: linear-gradient(135deg, #ff7f50, #ff6333); 
    color: #fff; 
    padding: 60px 20px; 
    text-align: center; 
}
.hero h1 { font-size: 3rem; font-weight: 700; }

.filter-buttons {
    margin: 40px 0 20px;
}
.filter-btn { 
    display: inline-block; 
    background: #111; 
    color: #ff7f50; 
    border: 1px solid #ff7f50; 
    border-radius: 50px; 
    padding: 10px 20px; 
    margin: 5px; 
    font-weight: 600; 
    cursor: pointer; 
    text-decoration: none; 
    transition: 0.3s; 
}
.filter-btn:hover, .filter-btn.active { 
    background: #ff7f50; 
    color: #111; 
}

.product-section { padding: 20px 0; }
.product-card { 
    background: #111; 
    border-radius: 20px; 
    overflow: hidden; 
    box-shadow: 0 0 20px rgba(255,127,80,0.2); 
    transition: transform 0.3s, box-shadow 0.3s; 
}
.product-card:hover { 
    transform: translateY(-8px); 
    box-shadow: 0 0 30px rgba(255,127,80,0.4); 
}
.product-card img { 
    height: 200px; 
    object-fit: cover; 
    width: 100%; 
}
.product-card .card-body { padding: 20px; }
.card-title { color: #ff7f50; font-weight: 700; }
.price { color: #ff0057; font-weight: 700; font-size: 1.1rem; }

.btn-addtocart { 
    background: linear-gradient(135deg, #ff7f50, #ff0057); 
    color: #fff; 
    border: none; 
    border-radius: 30px; 
    padding: 8px 20px; 
    font-weight: 600; 
    transition: all 0.3s ease; 
}
.btn-addtocart:hover { 
    background: linear-gradient(135deg, #ff0057, #ff7f50); 
    transform: translateY(-2px); 
}

.quantity-input { 
    max-width: 60px; 
    border-radius: 30px; 
    border: 1px solid #ff7f50; 
    text-align: center; 
    padding: 6px 10px; 
    background: #222; 
    color: #fff; 
}
.quantity-input:focus { 
    border-color: #ff7f50; 
    box-shadow: 0 0 0 2px rgba(255,127,80,0.2); 
    outline: none; 
}

.pagination .page-link { 
    background: #111; 
    color: #ff7f50; 
    border: 1px solid #ff7f50; 
}
.pagination .page-link:hover { 
    background: #ff7f50; 
    color: #111; 
}
.pagination .active .page-link { 
    background: #ff7f50; 
    color: #111; 
    border-color: #ff7f50; 
}
</style>
</head>
<body>
<?php include "../partial/_navbar.php"; ?>

<div class="hero">
  <h1>Shop Headphones</h1>
  <p>Explore the latest in high-quality audio</p>
</div>

<div class="filter-buttons container text-center">
  <a href="?category=all" class="filter-btn <?php if($filterCategory=='all') echo 'active'; ?>">All</a>
  <a href="?category=Over-ear" class="filter-btn <?php if($filterCategory=='Over-ear') echo 'active'; ?>">Over-ear</a>
  <a href="?category=On-ear" class="filter-btn <?php if($filterCategory=='On-ear') echo 'active'; ?>">On-ear</a>
  <a href="?category=In-ear" class="filter-btn <?php if($filterCategory=='In-ear') echo 'active'; ?>">In-ear</a>
  <a href="?category=Wired" class="filter-btn <?php if($filterCategory=='Wired') echo 'active'; ?>">Wired</a>
  <a href="?category=Wireless" class="filter-btn <?php if($filterCategory=='Wireless') echo 'active'; ?>">Wireless</a>
  <a href="?category=Bluetooth" class="filter-btn <?php if($filterCategory=='Bluetooth') echo 'active'; ?>">Bluetooth</a>
</div>

<div class="container product-section">
  <div class="row g-4">
    <?php 
    if ($result1->num_rows > 0) {
        while ($row = $result1->fetch_assoc()) {
            echo "
            <div class='col-md-4'>
                <div class='card product-card'>
                    <a href='detail2.php?id=" . $row['id'] . "'><img src='". $row['image'] ."' class='card-img-top'></a>
                    <div class='card-body'>
                        <h5 class='card-title'>". $row['brand'] . " " . $row['model'] ."</h5>
                        <p class='price'>₹". $row['price'] ."</p>
                        <p class='card-text'>". $row['description'] ."</p>
                        <form action='addtocart.php' method='POST' class='mt-3 d-flex align-items-center gap-2'>
                          <input type='hidden' name='product_id' value='". $row['id'] ."'>
                          <input type='hidden' name='product_type' value='headphones'>
                          <input type='hidden' name='return_url' value='". $_SERVER['REQUEST_URI'] ."'>
                          <input type='number' name='quantity' value='1' min='1' class='form-control quantity-input' />
                          <button type='submit' class='btn btn-addtocart'>Add to Cart 🛒</button>
                        </form>
                    </div>
                </div>
            </div>";
        }
    } else {
        echo "<p class='text-center'>No headphones found.</p>";
    }
    ?>
  </div>
</div>

<div class="text-center my-4">
  <nav>
    <ul class="pagination justify-content-center">
      <?php
        $baseUrl = "?category=$filterCategory&page=";
        if ($page > 1) echo "<li class='page-item'><a class='page-link' href='". $baseUrl . ($page - 1) ."'>Previous</a></li>";
        for ($i = 1; $i <= $totalPages; $i++) {
          $active = ($i == $page) ? "active" : "";
          echo "<li class='page-item $active'><a class='page-link' href='". $baseUrl . $i ."'>$i</a></li>";
        }
        if ($page < $totalPages) echo "<li class='page-item'><a class='page-link' href='". $baseUrl . ($page + 1) ."'>Next</a></li>";
      ?>
    </ul>
  </nav>
</div>

<?php include "../partial/_footer.php"; ?>
</body>
</html>
