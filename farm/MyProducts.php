<?php
session_start();
include 'db.php'; // your db connection file

// Check if farmer is logged in
if (!isset($_SESSION['farmer_id'])) {
    header('Location: SELLER CENTER.php');
    exit();
}

$farmer_id = $_SESSION['farmer_id'];

// Handle delete request
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM product WHERE product_id = $delete_id AND farmer_id = $farmer_id");
    header("Location: myproducts.php");
    exit();
}

// Fetch products
$result = mysqli_query($conn, "SELECT * FROM product WHERE farmer_id = $farmer_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>AgriByte Seller Center - My Products</title>
  <link rel="stylesheet" href="MyProducts.css" />
</head>
<body>
  <header class="header">
    <div class="logo"><h1>AgriByte</h1> <span><h1>Seller Centre</h1></span></div>
  </header>

  <div class="container">
    <aside class="sidebar">
      <h3>Order</h3>
      <ul>
        <li><a href="seller-dashbord.php">Dashboard</a></li>
        <li><a href="MyOrdersALL.php">Consumer Orders</a></li>
      </ul>

      <h3>Product</h3>
      <ul>
        <li class="active">My Products</li>
        <li><a href="MyProductaddnewproduct.html">Add New Product</a></li>
      </ul>

      <h3>Finance</h3>
      <ul>
        <li><a href="MyIncome.php">My Income</a></li>
        
      </ul>

      <h3>Settings</h3>
      <ul>
        <li><a href="seller-account.php">My Account</a></li>
        <li><a href="SELLER CENTER.php">Log Out</a></li>
      </ul>
    </aside>

    <main class="main-content">
    
      <div class="actions">
        <a href="MyProductaddnewproduct.html" class="add-btn">+ Add a New Product</a>
      </div>

      <table class="order-table">
        <thead>
          <tr>
            <th>Product(s)</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Country</th>
            <th>Description</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($result)) : ?>
            <tr>
              <td><strong><?= htmlspecialchars($row['product_name']) ?></strong></td>
              <td>₱<?= number_format($row['price'], 2) ?></td>
              <td><?= $row['stock'] ?></td>
              <td><?= htmlspecialchars($row['country']) ?></td>
              <td><?= htmlspecialchars($row['description']) ?></td>
              <td>
                <a href="MyProducteditnewproduct.php?product_id=<?= $row['product_id'] ?>" class="btn ship-btn">Edit</a>
                <a href="delete_product.php?product_id=<?= $row['product_id'] ?>" class="btn cancel-btn" onclick="return confirm('Delete this product?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>

          <?php if (mysqli_num_rows($result) === 0): ?>
            <tr class="empty">
              <td colspan="6">No products found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </main>
  </div>
</body>
</html>
