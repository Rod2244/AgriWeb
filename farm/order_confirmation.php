<?php
include 'db.php';
session_start();

if (!isset($_SESSION['consumer_id'])) {
    header("Location: login.php");
    exit();
}
$consumer_id = $_SESSION['consumer_id'];
$orderId = isset($_GET['order_id']) ? intval($_GET['order_id']) : null;
$total = isset($_GET['total']) ? floatval($_GET['total']) : null;

if (!$orderId) {
    die("Order ID is missing!");
}

// Fetch order details and items
$sql_order = "SELECT * FROM orders WHERE order_id = ? AND consumer_id = ?";
$stmt_order = $conn->prepare($sql_order);
$stmt_order->bind_param("ii", $orderId, $consumer_id);
$stmt_order->execute();
$result_order = $stmt_order->get_result();
$order = $result_order->fetch_assoc();
$stmt_order->close();

$sql_items = "SELECT oi.quantity, oi.price, p.product_name, p.image_url
              FROM order_items oi
              JOIN product p ON oi.product_id = p.product_id
              WHERE oi.order_id = ?";
$stmt_items = $conn->prepare($sql_items);
$stmt_items->bind_param("i", $orderId);
$stmt_items->execute();
$result_items = $stmt_items->get_result();
$order_items = $result_items->fetch_all(MYSQLI_ASSOC);
$stmt_items->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
    </head>
<body>
    <h1>Thank you for your order!</h1>
    <p>Your Order ID is: <?php echo htmlspecialchars($orderId); ?></p>
    <p>Total Amount: ₱<?php echo number_format($total, 2); ?></p>

    <h2>Order Details:</h2>
    <?php if (!empty($order_items)): ?>
        <ul>
            <?php foreach ($order_items as $item): ?>
                <li>
                    <?php if (!empty($item['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" style="width: 50px;">
                    <?php endif; ?>
                    <?php echo htmlspecialchars($item['product_name']); ?> - Quantity: <?php echo htmlspecialchars($item['quantity']); ?> - Price: ₱<?php echo number_format($item['price'], 2); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No items found in this order.</p>
    <?php endif; ?>

    <p><a href="consumer_page.php">Continue Shopping</a></p>
</body>
</html>