<?php
include 'db.php';
session_start();

// Check if the consumer is logged in.
if (isset($_SESSION['consumer_id']) && isset($_SESSION['email'])) {
    $loggedInEmail = $_SESSION['email'];
    $consumer_id = $_SESSION['consumer_id']; // Get the consumer ID
} else {
    // If the user is not logged in, redirect to login
    header("Location: LOGIN.php");
    exit();
}

// Fetch consumer profile image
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
//$productId = isset($_GET['product_id']) ? intval($_GET['product_id']) : null;
$orderId = isset($_GET['order_id']) ? intval($_GET['order_id']) : null;
$total = isset($_GET['total']) ? floatval($_GET['total']) : null;
//$productIdsString = isset($_GET['product_id']) ? $_GET['product_id'] : null;
/*
$sql = "SELECT * FROM product WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $productIdsString);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
*/

// Get the product ID from the URL
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : null;

if (!$product_id) {
    die("Product ID is missing!haha123haha");
}

// Fetch product details
$sql = "SELECT * FROM product WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();


// Handle adding to cart
if (isset($_POST['add_to_cart'])) {
    // Get the quantity from the form
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    // Calculate the subtotal
    $subtotal = $product['price'] * $quantity;

    // Insert into the cart table
    $sql_insert_cart = "INSERT INTO cart (consumer_id, product_id, quantity, subtotal) VALUES (?, ?, ?, ?);";
    $stmt_insert_cart = $conn->prepare($sql_insert_cart);
    if ($stmt_insert_cart) {
        $stmt_insert_cart->bind_param("iiii", $consumer_id, $product_id, $quantity, $subtotal);
        if ($stmt_insert_cart->execute()) {
            echo "<script>alert('Product added to cart successfully!'); window.location.href = 'consumer_product.php?product_id=" . urlencode($product_id) . "';</script>";
            exit();
        } else {
            error_log("Error inserting into cart: " . $stmt_insert_cart->error);
            echo "<script>alert('Error adding product to cart.');</script>";
        }
        $stmt_insert_cart->close();
    } else {
        error_log("Error preparing cart insert statement: " . $conn->error);
        echo "<script>alert('Error preparing cart operation.');</script>";
    }
}

function get_products() {
    global $conn;
    $query = "SELECT product_id, product_name, price, image_url, description FROM product";
    $result = mysqli_query($conn, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    }
    $products = mysqli_fetch_all($result, MYSQLI_ASSOC);
    return $products;
}
$products = get_products();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.min.css' />
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css' />
    <title><?php echo htmlspecialchars($product['product_name']); ?> - Product Details</title>
    <link rel="stylesheet" href="product_style.css">
    <link rel="stylesheet" href="homepage.css">
    <style>
        .header {
            margin-bottom: 20px;
        }
        /* Ensure the profile image is displayed correctly */
        #profile-pic {
            width: 50px;
            /* Adjust as needed */
            height: 50px;
            border-radius: 50%;
            /* Make it a circle */
            object-fit: cover;
            /* Maintain aspect ratio and fill container */
            cursor: pointer;
            /* Indicate it's clickable */
        }

        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background-color: #fff;
            border: 1px solid rgba(0, 0, 0, .15);
            border-radius: .25rem;
            padding: .5rem 0;
            z-index: 1000;
            display: none;
            /* Initially hidden */
            min-width: 200px;
        }

        .dropdown-menu a {
            display: block;
            padding: .25rem 1.5rem;
            clear: both;
            font-weight: 400;
            color: #212529;
            text-align: inherit;
            white-space: nowrap;
            background-color: transparent;
            border: 0;
            text-decoration: none;
            /* Remove underline */
        }

        .dropdown-menu a:hover,
        .dropdown-menu a:focus {
            color: #fff;
            background-color: #007bff;
            /* Bootstrap's primary color for hover */
            text-decoration: none;
            /* Keep no underline on hover */
        }
    </style>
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
                        <a href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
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
                    <a class="nav-link" href="shopping_cart.php"><i class="fas fa-shopping-cart"></i> <span id="cart-item" class="badge badge-danger"></span></a>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="left">
            <img id="main-img" src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="Product" />
            <div class="thumbnails">
                <?php
                if (isset($product['images'])) {
                    $images = json_decode($product['images'], true);
                    if (is_array($images)) {
                        foreach ($images as $image) {
                            echo "<img src='" . htmlspecialchars($image) . "' onclick='changeImage(this.src)' />";
                        }
                    }
                }
                ?>
            </div>
        </div>

        <div class="right">
            <div class="product-title"><?php echo htmlspecialchars($product['product_name']); ?></div>

            <div class="price">₱<?php echo number_format($product['price'], 2); ?></div>

            <div class="shipping">
                <strong>Shipping to:</strong> Metro Manila <br />
                <strong>Shipping Fee:</strong> ₱0 - ₱36
            </div>

            <form method="post" action="consumer_product.php?product_id=<?php echo htmlspecialchars($product['product_id']); ?>">
                <div class="quantity">
                    <label for="qty">Quantity:</label>
                    <input type="number" id="qty" name="quantity" value="1" min="1" />
                    <span class="old-price"><?php echo htmlspecialchars($product['stock']); ?></span>
                </div>
                <div class="btns">
                    <button type="submit" class="add" name="add_to_cart">Add to Cart</button>
                    <a href="specify_location.php?product_id=<?php echo htmlspecialchars($product['product_id']); ?>"><button type="button" class="buy">Buy Now</button></a>         
                </div>
            </form>

            <div class="product-specs" style="margin-top: 20px;">
                <h3>Specifications</h3>
                <ul>
                    <li><strong>Product Type:</strong> <?php echo htmlspecialchars($product['product_type']); ?></li>
                    <li><strong>Weight:</strong> <?php echo htmlspecialchars($product['weight']); ?></li>
                    <li><strong>Origin:</strong> <?php echo htmlspecialchars($product['country']); ?></li>
                    <li><strong>Packaging:</strong> <?php echo htmlspecialchars($product['packaging']); ?></li>
                </ul>
            </div>

            <div class="product-description" style="margin-top: 30px;">
                <h3>Description</h3>
                <p><?php echo htmlspecialchars($product['description']); ?></p>
            </div>
        </div>
    </div>

    <h3 style="text-align: center; margin-top: 40px;">Buy More Products</h3>
    <div class="discover-products-container">
        <div class="discover-products-grid">
            <?php if (empty($products)): ?>
                <p>No products available.</p>
            <?php else: ?>
                <?php foreach ($products as $prod): ?>
                    <div class="product-item">
                        <a href="consumer_product.php?product_id=<?php echo htmlspecialchars($prod['product_id']); ?>">
                            <?php if (!empty($prod['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($prod['image_url']); ?>" alt="<?php echo htmlspecialchars($prod['product_name']); ?>">
                            <?php else: ?>
                                <img id="page-product" src="./product_pics/placeholder.jpg" alt="No Image" >
                            <?php endif; ?>
                        </a>
                        <p><?php echo htmlspecialchars($prod['product_name']); ?></p>
                        <p>₱<?php echo htmlspecialchars(number_format($prod['price'], 2)); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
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

        function changeImage(src) {
            document.getElementById('main-img').src = src;
        }
    </script>
</body>