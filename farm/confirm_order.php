<?php session_start();
include 'db.php';
// Check if the consumer is logged in.  It's good practice to do this check early.
if (isset($_SESSION['consumer_id']) && isset($_SESSION['email'])) {
    $loggedInEmail = $_SESSION['email'];
    $consumer_id = $_SESSION['consumer_id']; // Get the consumer ID
} else {
    // If the user is not logged in, you might want to set these to null
    $consumer_id = null; // Or some other default/error value.
}

$consumer_id = $_SESSION['consumer_id'];
$order_data = $_SESSION['buy_now_order'];

// ... (profile image fetching) ...

$error = '';
if (isset($_POST['place_order'])) {
    $order_date = date("Y-m-d H:i:s");
    $status = 'Pending';
    $payment_method = $order_data['payment_method']; // Get payment method from session

    // Insert into orders table, including payment_method
    $sql_order = "INSERT INTO orders (consumer_id, order_date, status, location, payment_method) VALUES (?, ?, ?, ?, ?)";
    $stmt_order = $conn->prepare($sql_order);
    if ($stmt_order) {
        $stmt_order->bind_param("issss", $consumer_id, $order_date, $status, $order_data['delivery_location'], $payment_method);
        if ($stmt_order->execute()) {
            $order_id = $conn->insert_id;

            // Insert into order_items table
            $sql_order_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt_order_item = $conn->prepare($sql_order_item);
            if ($stmt_order_item) {
                $stmt_order_item->bind_param("iiid", $order_id, $order_data['product_id'], $order_data['quantity'], $order_data['product_price']);
                if ($stmt_order_item->execute()) {
                    unset($_SESSION['buy_now_order']); // Clear session data
                    header("Location: order_confirmation.php?order_id=" . $order_id); // Success redirection
                    exit();
                } else {
                    $error = "Error adding item to order: " . $stmt_order_item->error;
                    error_log("Database Error (order_items Insert): " . $stmt_order_item->error);
                }
                $stmt_order_item->close();
            } else {
                $error = "Error preparing order item statement: " . $conn->error;
                error_log("Database Error (order_items Prepare): " . $conn->error);
            }
        } else {
            $error = "Error placing order: " . $stmt_order->error;
            error_log("Database Error (orders Insert): " . $stmt_order->error);
        }
        $stmt_order->close();
    } else {
        $error = "Error preparing order statement: " . $conn->error;
        error_log("Database Error (orders Prepare): " . $conn->error);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriByte: Confirm Your Order</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="SIGNUP.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F2F5F1;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .confirm-container {
            max-width: 600px;
            margin: 60px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
            border: 1px solid #d0e6d2;
        }

        .confirm-container h2 {
            color: #3A7D44;
            margin-bottom: 20px;
            text-align: center;
        }

        .order-summary {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9f9f9;
        }

        .summary-item {
            margin-bottom: 10px;
        }

        .summary-item strong {
            font-weight: bold;
        }

        .confirm-button {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .confirm-button:hover {
            background-color: #1e7e34;
        }

        .error-message {
            color: red;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="confirm-container">
        <h2>Confirm Your Order</h2>

        <?php if ($error): ?>
            <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <div class="order-summary">
            <h3>Order Details:</h3>
            <div class="summary-item"><strong>Product:</strong> <?php echo htmlspecialchars($order_data['product_name']); ?></div>
            <div class="summary-item"><strong>Price:</strong> ₱<?php echo number_format($order_data['product_price'], 2); ?></div>
            <div class="summary-item"><strong>Quantity:</strong> <?php echo htmlspecialchars($order_data['quantity']); ?></div>
            <div class="summary-item"><strong>Delivery To:</strong> <?php echo htmlspecialchars($order_data['delivery_location']); ?></div>
            <div class="summary-item"><strong>Payment Method:</strong> <?php echo htmlspecialchars($order_data['payment_method']); ?></div>
            <div class="summary-item"><strong>Total:</strong> ₱<?php echo number_format($order_data['product_price'] * $order_data['quantity'], 2); ?></div>
        </div>

        <form method="post">
            <button type="submit" class="confirm-button" name="place_order">Place Order</button>
        </form>
    </div>
</body>
</html>