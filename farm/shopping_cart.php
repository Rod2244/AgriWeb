<?php
include 'db.php';
session_start();

// Check if the consumer is logged in.
if (!isset($_SESSION['consumer_id'])) {
    header("Location: ./html_files/LOGIN.html");
    exit();
}
$consumer_id = $_SESSION['consumer_id'];

if ($consumer_id !== null) {
    $query = "SELECT profile_image FROM consumer WHERE consumer_id = ?";
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param("i", $consumer_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result) {
            $consumer = $result->fetch_assoc();
            if ($consumer && isset($consumer['profile_image']) && !empty($consumer['profile_image'])) {
                $profile_image = $consumer['profile_image'];
            }
            $result->free_result();
        } else {
            error_log("Error getting result: " . $stmt->error);
        }
        $stmt->close();
    } else {
        error_log("Error preparing statement: " . $conn->error);
    }
}

// Handle deleting items from the cart (Keep this)
if (isset($_POST['delete_item']) && isset($_POST['item_id_to_delete'])) {
    $item_id_to_delete = intval($_POST['item_id_to_delete']);
    $sql_delete = "DELETE FROM cart WHERE item_id = ? AND consumer_id = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    if ($stmt_delete) {
        $stmt_delete->bind_param("ii", $item_id_to_delete, $consumer_id);
        if ($stmt_delete->execute()) {
            echo "<script>alert('Item removed from cart.'); window.location.href = 'shopping_cart.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error removing item from cart.');</script>";
        }
        $stmt_delete->close();
    } else {
        echo "<script>alert('Error preparing delete statement.');</script>";
    }
}

// Handle updating quantity (Keep this)
if (isset($_POST['update_quantity']) && isset($_POST['item_id_to_update']) && isset($_POST['quantity'])) {
    $item_id_to_update = intval($_POST['item_id_to_update']);
    $new_quantity = max(0, intval($_POST['quantity'])); // Ensure quantity is not negative

    // Fetch product price to recalculate subtotal
    $sql_price = "SELECT p.price FROM cart c JOIN product p ON c.product_id = p.product_id WHERE c.item_id = ? AND c.consumer_id = ?";
    $stmt_price = $conn->prepare($sql_price);
    if ($stmt_price) {
        $stmt_price->bind_param("ii", $item_id_to_update, $consumer_id);
        $stmt_price->execute();
        $result_price = $stmt_price->get_result();
        if ($product_data = $result_price->fetch_assoc()) {
            $new_subtotal = $product_data['price'] * $new_quantity;
            $sql_update = "UPDATE cart SET quantity = ?, subtotal = ? WHERE item_id = ? AND consumer_id = ?";
            $stmt_update = $conn->prepare($sql_update);
            if ($stmt_update) {
                $stmt_update->bind_param("diii", $new_quantity, $new_subtotal, $item_id_to_update, $consumer_id);
                if ($stmt_update->execute()) {
                    echo "<script>window.location.href = 'shopping_cart.php';</script>"; // Reload to show updated info
                    exit();
                } else {
                    echo "<script>alert('Error updating quantity.');</script>";
                }
                $stmt_update->close();
            } else {
                echo "<script>alert('Error preparing update statement.');</script>";
            }
        }
        $stmt_price->close();
    }
}

// Fetch cart items for the logged-in consumer (Keep this)
$sql_cart_items = "SELECT c.item_id, p.product_id, p.product_name, p.price, p.image_url, c.quantity, c.subtotal
                    FROM cart c
                    JOIN product p ON c.product_id = p.product_id
                    WHERE c.consumer_id = ?";
$stmt_cart_items = $conn->prepare($sql_cart_items);
$cart_items = [];
$total_price = 0;

if ($stmt_cart_items) {
    $stmt_cart_items->bind_param("i", $consumer_id);
    $stmt_cart_items->execute();
    $result_cart_items = $stmt_cart_items->get_result();
    if ($result_cart_items) {
        while ($row = $result_cart_items->fetch_assoc()) {
            $cart_items[] = $row;
            $total_price += $row['subtotal'];
        }
    } else {
        error_log("Error fetching cart items: " . $stmt_cart_items->error);
        echo "<p class='error'>Error fetching your cart.</p>";
    }
    $stmt_cart_items->close();
} else {
    error_log("Error preparing cart items statement: " . $conn->error);
    echo "<p class='error'>Error preparing to fetch your cart.</p>";
}

//--------------------------------------------------------------------------
//  INSERTED CHECKOUT.PHP CODE (Modified - Auto Increment for order_id and deleting cart items)
//--------------------------------------------------------------------------

// Check if user is logged in (Reusing the earlier check, but good to have)
if (!isset($_SESSION['consumer_id']) || !isset($_SESSION['email'])) {
    // Redirect to login page with a user-friendly message
    header("Location: login.php?error=Please+log+in+to+place+an+order.");
    exit();
}

$loggedInEmail = $_SESSION['email'];  // Assuming you might use this later
$consumerId = $_SESSION['consumer_id'];

$tableName = 'orders';
$columnName = 'payment_method';

$enumValues = [];

// Fetch ENUM values from the database (Keep this)
$query_enum = "SHOW COLUMNS FROM `$tableName` LIKE '$columnName'";
$result_enum = $conn->query($query_enum);

if ($result_enum) {
    if ($result_enum->num_rows > 0) {
        $row_enum = $result_enum->fetch_assoc();
        $enumString = $row_enum['Type'];
        preg_match('/^enum\((.*)\)$/i', $enumString, $matches_enum);

        if (isset($matches_enum[1])) {
            $enumValues = str_getcsv($matches_enum[1], ',', "'");
        } else {
            error_log("ENUM values not found in database for column: $columnName in table: $tableName");
            $error_message = "Payment methods are not configured correctly.";
        }
    } else {
        error_log("Column: $columnName not found in table: $tableName");
        $error_message = "Payment methods are not configured correctly.";
    }
} else {
    $error_message = "Database error: " . $conn->error;
    error_log("Database query error: " . $conn->error);
}

// Process the form submission (Modified to handle cart items and deletion)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['checkout_selected']) && !empty($_POST['selected_items'])) {
    $selectedItemIds = $_POST['selected_items'];

    if (is_array($selectedItemIds) && !empty($selectedItemIds)) {
        $deliveryLocation = filter_input(INPUT_POST, 'specify_location', FILTER_SANITIZE_STRING);
        $paymentMethod = filter_input(INPUT_POST, 'payment_method', FILTER_SANITIZE_STRING);

        // Validation
        if (empty($deliveryLocation) || empty($paymentMethod)) {
            $error_message = "Please specify your delivery location and select a payment method.";
        } elseif (!in_array($paymentMethod, $enumValues)) {
            $error_message = "Invalid payment method selected.";
        } else {
            $orderDate = date("Y-m-d H:i:s");
            $totalQuantity = 0;
            $overallTotalPrice = 0;
            $itemsToDelete = [];
            $productIdsArray = []; // Array to store product IDs

            // Fetch details of the selected cart items
            $selectedCartItems = [];
            $placeholders = implode(',', array_fill(0, count($selectedItemIds), '?'));
            $sql_selected_cart = "SELECT c.item_id, p.product_id, c.quantity, c.subtotal
                                    FROM cart c
                                    JOIN product p ON c.product_id = p.product_id
                                    WHERE c.consumer_id = ? AND c.item_id IN ($placeholders)";
            $stmt_selected_cart = $conn->prepare($sql_selected_cart);
            $stmt_selected_cart->bind_param(str_repeat('i', count($selectedItemIds) + 1), $consumerId, ...$selectedItemIds);
            $stmt_selected_cart->execute();
            $result_selected_cart = $stmt_selected_cart->get_result();

            if ($result_selected_cart) {
                while ($item = $result_selected_cart->fetch_assoc()) {
                    $selectedCartItems[] = $item;
                    $productIdsArray[] = $item['product_id']; // Add product ID to the array
                    $totalQuantity += $item['quantity'];
                    $overallTotalPrice += $item['subtotal'];
                    $itemsToDelete[] = $item['item_id'];
                }
                $result_selected_cart->free_result();
            }
            $stmt_selected_cart->close();

            $productIdsString = implode(',', $productIdsArray); // Convert the array to a comma-separated string

            if (!empty($selectedCartItems)) {
                // Begin transaction (for data integrity)
                $conn->begin_transaction();

                try {
                $product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : null;
                // Insert order header
                $query_order = "INSERT INTO `orders` (`consumer_id`, `order_date`, `location`, `payment_method`, `total`, `product_id`, `quantity`) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt_order = $conn->prepare($query_order);
                $stmt_order->bind_param("ssssdsi", $consumerId, $orderDate, $deliveryLocation, $paymentMethod, $overallTotalPrice, $productIdsString, $totalQuantity);
                $stmt_order->execute();
                $orderId = $conn->insert_id; // Get the auto-generated order ID
                $stmt_order->close();

                // Insert order items (This part remains the same as it inserts individual items)
                $query_items = "INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`) VALUES (?, ?, ?, ?)";
                $stmt_items = $conn->prepare($query_items);

                foreach ($selectedCartItems as $item) {
                    $productId = $item['product_id'];
                    $quantity = $item['quantity'];
                    $price = $item['subtotal'] / $item['quantity']; // Calculate unit price
                    $stmt_items->bind_param("siid", $orderId, $productId, $quantity, $price);
                    $stmt_items->execute();
                }
                $stmt_items->close();

                // Delete the checked out items from the cart (This part remains the same)
                $placeholders_delete = implode(',', array_fill(0, count($itemsToDelete), '?'));
                $sql_delete_cart = "DELETE FROM cart WHERE consumer_id = ? AND item_id IN ($placeholders_delete)";
                $stmt_delete_cart = $conn->prepare($sql_delete_cart);
                $stmt_delete_cart->bind_param(str_repeat('i', count($itemsToDelete) + 1), $consumerId, ...$itemsToDelete);
                $stmt_delete_cart->execute();
                $stmt_delete_cart->close();

                $conn->commit();
                header("Location: order_confirmation.php?&order_id=$orderId&total=$overallTotalPrice");
                exit();

            } catch (Exception $e) {
                $conn->rollback();
                $error_message = "Error placing your order: " . $e->getMessage();
                error_log("Database error placing order: " . $e->getMessage());
            }
            } else {
                $error_message = "No selected items found in your cart.";
            }
        }
    } else {
        $error_message = "Please select items to checkout.";
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['checkout_selected']) && empty($_POST['selected_items'])) {
    $error_message = "Please select items to checkout.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AgriByte: Shopping Cart</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="shop.css">
    <link rel="stylesheet" href="shopping_cart.css" />
    <link rel="stylesheet" href="cart_css.css">
</head>
<body>
    <header class="header">
        <div class="top-bar-container">
            <div class="top-left">
                <a href="SELLER CENTER.php">Seller Centre</a>
            </div>
            <div class="top-right">
                <?php if (isset($consumer_id)): ?>
                    <img src="<?php echo htmlspecialchars($profile_image); ?>" alt='Account Profile Picture' id='profile-pic' onclick='toggleDropdown()' />
                    <div class="dropdown-menu" id="dropdown">
                        <a href="consumer_profile.php"><i class="fas fa-user"></i> Edit Consumer Profile</a>
                        <a href="help.php"><i class="fas fa-question-circle"></i> Help</a>
                        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                <?php else: ?>
                    <a href="LOGIN.php">Login</a>
                    <a href="SIGNUP.php">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="main-header">
            <div class="logo-container">
                <div class="logo-pic">
                    <a href="consumer_page.php"><img src="./images/Screenshot 2025-04-26 093917.png" alt="AgriByte Logo"></a>
                </div>
            </div>

            <div class="search-cart-wrapper">
                <div class="search-container">
                    <input type="text" placeholder="Search here">
                    <button class="search-btn">Search</button>
                </div>
                <div class="cart-container">
                    <a href="shopping_cart.php"><i class="fas fa-shopping-cart"></i></a>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="text-center m-0">Agri-Cart</h1>
    </div>

    <?php if (empty($cart_items)): ?>
        <p class="empty-cart">Your cart is empty.</p>
    <?php else: ?>
        <div id="cartItemsContainer">
            <?php foreach ($cart_items as $item): ?>
                <div class="row gy-3 cart-item-row" data-subtotal="<?php echo htmlspecialchars($item['subtotal']); ?>">
                    <div class="col-12 border rounded p-3 d-flex align-items-center justify-content-between bg-white cart-item">
                        <input type="checkbox" class="select-item" aria-label="Select this item">
                        <div class="d-flex align-items-center ms-2">
                            <?php if (!empty($item['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" style="width: 80px; height: 80px; object-fit: cover;" class="me-3" >
                            <?php else: ?>
                                <img src="./product_pics/placeholder.jpg" alt="No Image"><?php endif; ?>
                            <div>
                                <h5><?php echo htmlspecialchars($item['product_name']); ?></h5>
                                <p>Price: ₱<?php echo number_format($item['price'], 2); ?></p>
                            </div>
                        </div>
                        <div class="item-quantity-controls">
                            <form method="post">
                                <input type="hidden" name="item_id_to_update" value="<?php echo htmlspecialchars($item['item_id']); ?>">
                                <input type="number" name="quantity" class="quantity-input" value="<?php echo htmlspecialchars($item['quantity']); ?>" min="0" style="width: 80px;">
                                <button type="submit" class="update-button" name="update_quantity"><i class="fas fa-sync-alt"></i></button>
                            </form>
                        </div>
                        <div class="item-price item-subtotal">
                            ₱<?php echo number_format($item['subtotal'], 2); ?>
                        </div>
                        <form method="post">
                            <input type="hidden" name="item_id_to_delete" value="<?php echo htmlspecialchars($item['item_id']); ?>">
                            <button type="submit" class="delete-button" name="delete_item"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cart-total">
            <strong>Total Selected:</strong> <span id="totalSelectedPrice">₱0.00</span>
        </div>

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
                    <p>Select a payment method:</p>
                    <?php if (!empty($enumValues)) : ?>
                        <?php foreach ($enumValues as $value) : ?>
                            <input type="radio" id="<?php echo htmlspecialchars($value); ?>" name="payment_method" value="<?php echo htmlspecialchars($value); ?>" <?php echo (isset($paymentMethod) && $paymentMethod == $value) ? 'checked' : ''; ?>>
                            <label for="<?php echo htmlspecialchars($value); ?>"><?php echo htmlspecialchars($value); ?></label><br>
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

                <button type="submit" class="buy-now-btn" name="checkout_selected">Confirm Order</button>
            </form>
        </div>
        <?php endif; ?>
</div>

<script>
    function toggleDropdown() {
        const dropdown = document.getElementById("dropdown");
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
    }

    window.addEventListener("click", function (e) {
        const profilePic = document.getElementById("profile-pic");
        const dropdown = document.getElementById("dropdown");

        if (!profilePic.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = "none";
        }
    });

    const checkboxes = document.querySelectorAll('.select-item');
    const totalSelectedPriceElement = document.getElementById('totalSelectedPrice');
    let totalSelected = 0;

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const cartItemRow = this.closest('.cart-item-row');
            const subtotal = parseFloat(cartItemRow.dataset.subtotal);

            if (this.checked) {
                totalSelected += subtotal;
            } else {
                totalSelected -= subtotal;
            }

            totalSelectedPriceElement.textContent = `₱${totalSelected.toFixed(2)}`;
        });
    });

    // Add event listener to the checkout button to collect selected item IDs and Product IDs
    const checkoutButton = document.querySelector('button[name="checkout_selected"]');
    if (checkoutButton) {
        checkoutButton.addEventListener('click', function(event) {
            const selectedItems = Array.from(checkboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.closest('.cart-item-row').querySelector('input[name="item_id_to_delete"]').value);

            const productIds = Array.from(checkboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.closest('.cart-item-row').querySelector('div.cart-item > div.d-flex.align-items-center.ms-2 > div > h5').textContent);

            if (selectedItems.length === 0) {
                alert('Please select items to checkout.');
                event.preventDefault(); // Prevent form submission
            } else {
                // Create a hidden input to send the selected item IDs
                selectedItems.forEach(itemId => {
                    const itemIdInput = document.createElement('input');
                    itemIdInput.type = 'hidden';
                    itemIdInput.name = 'selected_items[]'; // Use array notation for multiple values
                    itemIdInput.value = itemId;
                    this.form.appendChild(itemIdInput);
                });

                // Create a hidden input to send the product IDs as a comma-separated string
                const productIdsInput = document.createElement('input');
                productIdsInput.type = 'hidden';
                productIdsInput.name = 'product_id'; // Single name to hold the comma-separated string
                productIdsInput.value = productIds.join(',');
                this.form.appendChild(productIdsInput);
            }
        });
    }
</script>
</body>
</html>