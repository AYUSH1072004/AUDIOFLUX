<?php
include 'admin_session.php';
include '../partial/_database.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize input

    // Fetch image path and delete it from the folder
    $query = "SELECT `image` FROM headphones WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        $imagePath = $row['image'];

        // Check if file exists and delete it
        if (!empty($imagePath) && file_exists($imagePath)) {
            unlink($imagePath);
        }
    }

    // Delete product from database
    $sql = "DELETE FROM headphones WHERE id = $id";
    mysqli_query($conn, $sql);

    // Redirect back to admin product page
    header("Location: admin_Product.php");
    exit();
}
?>
