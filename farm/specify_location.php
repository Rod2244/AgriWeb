<?php
// Include database connection
include 'db.php';
session_start();


////var_dump($_GET);
//exit();


// Check if user is logged in
if (!isset($_SESSION['consumer_id']) || !isset($_SESSION['email'])) {
    // Redirect to login page with a user-friendly message
    header("Location: login.php?error=Please+log+in+to+place+an+order.");
    exit();
}

$loggedInEmail = $_SESSION['email'];
$consumerId = $_SESSION['consumer_id'];

$productId = isset($_GET['product_id']) ? intval($_GET['product_id']) : null;

$tableName = 'orders';
$columnName = 'payment_method';

$enumValues = [];

// Fetch ENUM values from the database
$query = "SHOW COLUMNS FROM `$tableName` LIKE '$columnName'";
$result = $conn->query($query);

if ($result) {
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $enumString = $row['Type'];
        preg_match('/^enum\((.*)\)$/i', $enumString, $matches);

        if (isset($matches[1])) {
            $enumValues = str_getcsv($matches[1], ',', "'");
        } else {
            error_log("ENUM values not found in database for column: $columnName in table: $tableName");
            $error_message = "Payment methods are not configured correctly."; // Added user message
        }
    } else {
        error_log("Column: $columnName not found in table: $tableName");
        $error_message = "Payment methods are not configured correctly.";  // Added user message
    }
} else {
    $error_message = "Database error: " . $conn->error;
    error_log("Database query error: " . $conn->error);
}

// Hardcoded product ID for this page. You would normally get this from
// the product page, but we're simulating that here.


// Get product details (price) -  Added to fetch product price
function getProductPrice($conn, $productId)
{
    $query = "SELECT price FROM product WHERE product_id = ?"; //product table
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['price'];
    } else {
        return 0; // Or handle the error as appropriate for your application
    }
}

$productPrice = getProductPrice($conn, $productId);
if ($productPrice == 0) {
    $error_message = "Product price is not available.  Please contact support.";
    error_log("Product price is not available for product ID: $productId");
}


// Process the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $deliveryLocation = filter_input(INPUT_POST, 'specify_location', FILTER_SANITIZE_STRING);
    $paymentMethod = filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_STRING);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_SANITIZE_NUMBER_INT); // Get quantity

    // Check if required fields are filled
    if (empty($deliveryLocation) || empty($paymentMethod) || empty($quantity)) {
        $error_message = "Please specify your delivery location, select a payment method, and enter quantity.";
    } elseif (!in_array($paymentMethod, $enumValues)) {
        $error_message = "Invalid payment method selected.";
    } elseif ($quantity <= 0) {
        $error_message = "Quantity must be greater than zero.";
    } elseif ($productPrice == 0) {
        $error_message = "Product price is not available.  Please contact support.";
    } else {
        // Calculate total
        $total = $productPrice * $quantity;
        $orderDate = date("Y-m-d H:i:s");

        // Use a JOIN query to get product name
        // Use a JOIN query to get product name
        $query = "INSERT INTO `orders` (`consumer_id`, `order_date`, `location`, `payment_method`, `total`, `product_id`, `quantity`)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("isssdii", $consumerId, $orderDate, $deliveryLocation, $paymentMethod, $total, $productId, $quantity);

        if ($stmt->execute()) {
            // Get the last inserted ID (auto-incremented order_id)
            $orderId = $conn->insert_id;
            // Order inserted successfully
           header("Location: consumer_product.php?order_id=$orderId&total=$total&product_id=$productId"); // Redirect to consumer_product.php
            exit();
        } else {
            $error_message = "Error placing your order: " . $stmt->error;
            error_log("Database error inserting order: " . $stmt->error);
        }
        $stmt->close();
    }
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>Agribyte: Buy Now - Specify Location & Payment</title>
    <link rel="stylesheet" href="SIGNUP.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F2F5F1;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .buy-now-container {
            max-width: 600px;
            margin: 60px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
            border: 1px solid #d0e6d2;
        }

        .buy-now-container h2 {
            color: #3A7D44;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }

        textarea,
        select,
        input {
            /* Added input */
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        .buy-now-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #3A7D44;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 25px;
            transition: background 0.3s ease;
        }

        .buy-now-btn:hover {
            background-color: #2F5D35;
        }

        .error-message {
            color: red;
            margin-top: 10px;
            text-align: center;
        }

        #total_display {
            font-size: 20px;
            font-weight: bold;
            color: #3A7D44;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="buy-now-container">
        <h2>Specify Delivery & Payment</h2>

        <?php if (isset($error_message)) : ?>
            <p class="error-message"><?php echo htmlspecialchars($error_message); ?></p>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="specify_location">Delivery Location:</label>
                <textarea name="specify_location" id="specify_location" placeholder="Ex. Metro Manila, Street ng Pogi..."><?php echo isset($deliveryLocation) ? htmlspecialchars($deliveryLocation) : ''; ?></textarea>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity:</label>
                <input type="number" name="quantity" id="quantity" value="<?php echo isset($quantity) ? htmlspecialchars($quantity) : ''; ?>" required>
            </div>

            <div class="form-group">
                <p>Select a payment method:</p>
                <?php if (!empty($enumValues)) : ?>
                    <?php foreach ($enumValues as $value) : ?>
                        <input type="radio" id="<?= htmlspecialchars($value) ?>" name="payment_method" value="<?= htmlspecialchars($value) ?>" <?php echo (isset($paymentMethod) && $paymentMethod == $value) ? 'checked' : ''; ?>>
                        <label for="<?= htmlspecialchars($value) ?>"><?= htmlspecialchars($value) ?></label><br>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p>No payment methods available.</p>
                <?php endif; ?>
            </div>
            <?php if (isset($total)) : ?>
                <div id="total_display">
                    Total: <?php echo htmlspecialchars(number_format($total, 2)); ?>
                </div>
            <?php endif; ?>

            <button type="submit" class="buy-now-btn" name="confirm_purchase">Continue to Confirm Order</button>
        </form>
    </div>
    <?php if ($conn) {
        $conn->close();
    } ?>
</body>

</html>