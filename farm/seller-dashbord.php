<?php
session_start();
include 'db.php';

if (!isset($_SESSION['farmer_id'])) {
    echo "Access denied. Please log in.";
    exit();
}

$farmer_id = $_SESSION['farmer_id'];
$sql = "SELECT first_name FROM farmer WHERE farmer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();
$farmer = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard | Seller Centre</title>
  <link rel="stylesheet" href="seller-account.css" />
  <style>

    .dashboard-welcome {
        max-width: 800px;
        width: 100%;
        margin: 0 auto;
        text-align: center;
    }


    .dashboard-welcome h2 {
      font-size: 28px;
      color: #2c3e50;
    }

    .dashboard-welcome p {
      font-size: 16px;
      color: #555;
    }

    .dashboard-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }

    .dash-card {
      background: #ffffff;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.08);
      transition: transform 0.2s;
      text-decoration: none;
      color: #333;
    }

    .dash-card:hover {
      transform: translateY(-5px);
    }

    .dash-card h3 {
      font-size: 20px;
      margin-bottom: 10px;
    }

    .dash-card p {
      font-size: 14px;
      color: #777;
    }

    .dash-card-icon {
      font-size: 30px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <header class="header">
    <div class="logo"><h1>AgriByte</h1><span><h1>Seller Centre</h1></span></div>
  </header>

  <div class="container">
    <aside class="sidebar">
      <h3>Order</h3>
      <ul>
        <li class="active">Dashboard</li>
        <li><a href="MyOrdersALL.php">Consumer Orders</a></li>
      </ul>

      <h3>Product</h3>
      <ul>
        <li><a href="MyProducts.php">My Products</a></li>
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
      <div class="dashboard-welcome">
        <h2>Welcome, <?= htmlspecialchars($farmer['first_name']) ?> 👋</h2>
        <p>Here’s a quick overview of your seller tools. Select a section below to manage your shop.</p>

        <div class="dashboard-cards">
          <a href="MyOrdersALL.php" class="dash-card">
            <div class="dash-card-icon">📦</div>
            <h3>Manage Orders</h3>
            <p>Track, update, and manage your customer orders.</p>
          </a>

          <a href="MyProducts.php" class="dash-card">
            <div class="dash-card-icon">🌾</div>
            <h3>My Products</h3>
            <p>View or edit your listed farm products.</p>
          </a>

          <a href="MyProductaddnewproduct.html" class="dash-card">
            <div class="dash-card-icon">➕</div>
            <h3>Add New Product</h3>
            <p>Add fresh produce or goods to your catalog.</p>
          </a>

          <a href="MyIncome.php" class="dash-card">
            <div class="dash-card-icon">💰</div>
            <h3>My Income</h3>
            <p>Review your total earnings and transactions.</p>
          </a>

          <a href="seller-account.php" class="dash-card">
            <div class="dash-card-icon">⚙️</div>
            <h3>My Account</h3>
            <p>Update your seller information and preferences.</p>
          </a>
        </div>
      </div>
    </main>
  </div>
</body>
</html>
