<?php
session_start();
include 'db.php'; // your db connection file

// Check if farmer is logged in
if (!isset($_SESSION['farmer_id'])) {
    header('Location: SELLER CENTER.php');
    exit();
}

$farmer_id = $_SESSION['farmer_id'];

$sql = "
    SELECT 
        CONCAT(consumer.first_name, ' ', consumer.last_name) AS customer_name,
        consumer.email,
        product.product_name,
        product.price,
        order_items.quantity,
        orders.order_date,
        orders.location,
        (product.price * order_items.quantity) AS total,
        orders.status,
        order_items.order_id,
        order_items.product_id
    FROM order_items
    JOIN orders ON order_items.order_id = orders.order_id
    JOIN consumer ON orders.consumer_id = consumer.consumer_id
    JOIN product ON order_items.product_id = product.product_id
    WHERE product.farmer_id = ?
";


$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shopee Seller Orders Mockup</title>
  <link rel="stylesheet" href="MyOrdersALL.css" />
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
        <li class="active">Consumer Orders</li>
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
      
      <div class="filters">
        <select>
          <option>Order ID</option>
        </select>
        <input type="text" placeholder="Input order ID" />
        <select>
          <option>All Channels</option>
        </select>
        <button class="apply">Apply</button>
        <button class="reset">Reset</button>
      </div>

      <table class="order-table">
            <thead>
              <tr>
                <th>Customer(s)</th>
                <th>Email</th>
                <th>Location</th>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
              </tr> 
            </thead>
            <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['location']) ?></td>
                <td><?= htmlspecialchars($row['product_name']) ?></td>
                <td>₱<?= number_format($row['price'], 2) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td>₱<?= number_format($row['total'], 2) ?></td>
                <td><?= $row['order_date'] ?></td>
                <td>
                  <span class="status-badge <?= strtolower($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span>
                </td>
                <td>
                  <select class="status-dropdown" data-order-id="<?= $row['order_id'] ?>">
                    <option value="Processing" <?= $row['status'] == 'Processing' ? 'selected' : '' ?>>Processing</option>
                    <option value="Shipped" <?= $row['status'] == 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                    <option value="Accepted" <?= $row['status'] == 'Accepted' ? 'selected' : '' ?>>Accepted</option>
                  </select>
                  <br>
                  <button class="print-btn" 
                    data-order='<?= json_encode($row) ?>'>
                    🖨️ Print
                  </button>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="8">No orders found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
      <div id="receipt-modal" class="modal" style="display:none;">
        <div class="modal-content">
          <span class="close-btn">&times;</span>
          <div id="receipt-content"></div>
          <button onclick="printReceipt()">Print</button>
        </div>
      </div>
    </main>
  </div>
  <script>
    document.querySelectorAll('.status-dropdown').forEach(dropdown => {
      dropdown.addEventListener('change', function () {
        const orderId = this.dataset.orderId;
        const newStatus = this.value;

        if (confirm(`Are you sure you want to update the status to "${newStatus}"?`)) {
          fetch('update-order-status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `order_id=${orderId}&status=${newStatus}`
          })
          .then(response => response.text())
          .then(data => {
            console.log(data); // optional: check for debug
            location.reload(); // reload to reflect badge change
          });
        } else {
          this.value = this.querySelector('option[selected]').value; // revert change
        }
      });
    });
  </script>
  <script>
  document.querySelectorAll('.print-btn').forEach(button => {
    button.addEventListener('click', function () {
      const order = JSON.parse(this.dataset.order);
      const receiptHtml = `
        <div style="padding: 20px; font-family: Arial;">
          <h2>AgriByte - Order Receipt</h2>
          <hr>
          <p><strong>Customer:</strong> ${order.customer_name}</p>
          <p><strong>Email:</strong> ${order.email}</p>
          <p><strong>Location:</strong> ${order.location}</p>
          <p><strong>Product:</strong> ${order.product_name}</p>
          <p><strong>Price:</strong> ₱${parseFloat(order.price).toFixed(2)}</p>
          <p><strong>Quantity:</strong> ${order.quantity}</p>
          <p><strong>Total:</strong> ₱${parseFloat(order.total).toFixed(2)}</p>
          <p><strong>Date:</strong> ${order.order_date}</p>
          <p><strong>Status:</strong> ${order.status}</p>
          <hr>
          <p style="text-align:center;">Thank you for using AgriByte!</p>
        </div>
      `;

      const printWindow = window.open('', '', 'height=600,width=800');
      printWindow.document.write(`<html><head><title>Receipt</title></head><body>${receiptHtml}</body></html>`);
      printWindow.document.close();
      printWindow.focus();
      printWindow.print();
      printWindow.close();
    });
  });
</script>

</body>
</html>
