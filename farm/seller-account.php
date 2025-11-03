<?php
session_start();
include 'db.php'; // adjust to your actual DB connection file

// Make sure the farmer is logged in
if (!isset($_SESSION['farmer_id'])) {
    echo "Access denied. Please log in.";
    exit();
}

$farmer_id = $_SESSION['farmer_id'];

$sql = "SELECT * FROM farmer WHERE farmer_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $farmer = $result->fetch_assoc();
    if (isset($_POST['update_account'])) {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone_number'];
    $farm = $_POST['farm_name'];
    $location = $_POST['location'];
    $permit = $_POST['permit_number'];
    $postal = $_POST['postal_code'];

    $update_sql = "UPDATE farmer SET first_name=?, last_name=?, email=?, phone_number=?, farm_name=?, location=?, permit_number=?, postal_code=? WHERE farmer_id=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssssssssi", $first, $last, $email, $phone, $farm, $location, $permit, $postal, $farmer_id);
    
    if ($stmt->execute()) {
        echo "<script>alert('Account updated successfully!'); window.location.href='".$_SERVER['PHP_SELF']."';</script>";
        exit();
    } else {
        echo "<script>alert('Update failed. Please try again.');</script>";
    }
}

    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>My Seller Account</title>
        <link rel="stylesheet" href="seller-account.css" />
        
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
        <li><a href="MyProducts.php">My Products</a></li>
        <li><a href="MyProductaddnewproduct.html">Add New Product</a></li>
      </ul>

      <h3>Finance</h3>
      <ul>
        <li><a href="MyIncome.php">My Income</a></li>
        
      </ul>

      <h3>Settings</h3>
      <ul>
        <li class="active">My Account</li>
        <li><a href="SELLER CENTER.php">Log Out</a></li>
      </ul>
    </aside>
        <main class="main-content">
  <div class="account-header" style="margin-bottom: 20px;">
    <h2>👤 Seller Account Information</h2>
    <p>Review or update your account details below.</p>
    <button id="editBtn" class="edit-button">✏️ Edit Info</button>
  </div>

  <!-- View Mode -->
  <div class="account-card" id="viewInfo">
    <div class="account-row"><span class="label">Full Name:</span><span class="value"><?= htmlspecialchars($farmer['first_name'] . ' ' . $farmer['last_name']) ?></span></div>
    <div class="account-row"><span class="label">Email:</span><span class="value"><?= htmlspecialchars($farmer['email']) ?></span></div>
    <div class="account-row"><span class="label">Phone Number:</span><span class="value"><?= htmlspecialchars($farmer['phone_number']) ?></span></div>
    <div class="account-row"><span class="label">Farm Name:</span><span class="value"><?= htmlspecialchars($farmer['farm_name']) ?></span></div>
    <div class="account-row"><span class="label">Location:</span><span class="value"><?= htmlspecialchars($farmer['location']) ?></span></div>
    <div class="account-row"><span class="label">Permit Number:</span><span class="value"><?= htmlspecialchars($farmer['permit_number']) ?></span></div>
    <div class="account-row"><span class="label">Postal Code:</span><span class="value"><?= htmlspecialchars($farmer['postal_code']) ?></span></div>
  </div>

  <!-- Edit Form Mode -->
  <form method="POST" class="account-card" id="editForm" style="display: none;">
    <div class="account-row"><label class="label">First Name:</label><input class="input" type="text" name="first_name" value="<?= htmlspecialchars($farmer['first_name']) ?>" required></div>
    <div class="account-row"><label class="label">Last Name:</label><input class="input" type="text" name="last_name" value="<?= htmlspecialchars($farmer['last_name']) ?>" required></div>
    <div class="account-row"><label class="label">Email:</label><input class="input" type="email" name="email" value="<?= htmlspecialchars($farmer['email']) ?>" required></div>
    <div class="account-row"><label class="label">Phone:</label><input class="input" type="text" name="phone_number" value="<?= htmlspecialchars($farmer['phone_number']) ?>" required></div>
    <div class="account-row"><label class="label">Farm Name:</label><input class="input" type="text" name="farm_name" value="<?= htmlspecialchars($farmer['farm_name']) ?>"></div>
    <div class="account-row"><label class="label">Location:</label><input class="input" type="text" name="location" value="<?= htmlspecialchars($farmer['location']) ?>"></div>
    <div class="account-row"><label class="label">Permit #:</label><input class="input" type="text" name="permit_number" value="<?= htmlspecialchars($farmer['permit_number']) ?>"></div>
    <div class="account-row"><label class="label">Postal Code:</label><input class="input" type="text" name="postal_code" value="<?= htmlspecialchars($farmer['postal_code']) ?>"></div>
    
    <div style="text-align: right; margin-top: 20px;">
      <button type="submit" name="update_account" class="save-button">💾 Save Changes</button>
    </div>
  </form>
</main>

    <script>
  document.getElementById("editBtn").addEventListener("click", function () {
    document.getElementById("viewInfo").style.display = "none";
    document.getElementById("editForm").style.display = "block";
    this.style.display = "none"; // Hide Edit button
  });
</script>

    </body>
    </html>
    <?php
} else {
    echo "Farmer not found.";
}
?>
