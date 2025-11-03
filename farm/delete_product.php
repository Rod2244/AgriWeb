<?php
session_start();
include 'db.php';

if (!isset($_SESSION['farmer_id'])) {
    header('Location: SELLER CENTER.php');
    exit();
}

$farmer_id = $_SESSION['farmer_id'];

// Validate delete request
if (isset($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']);

    // Optional: prevent SQL injection with prepared statement
    $stmt = $conn->prepare("DELETE FROM product WHERE product_id = ? AND farmer_id = ?");
    $stmt->bind_param("ii", $product_id, $farmer_id);

    if ($stmt->execute()) {
        header("Location: myproducts.php?msg=deleted");
        exit();
    } else {
        die("Error deleting product: " . $stmt->error);
    }

} else {
    die("No product ID provided for deletion.");
}
?>
