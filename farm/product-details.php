<?php
include 'db.php'; // Assuming db.php already creates a mysqli connection ($conn)

$product_id = isset($_GET['product_id']) ? $_GET['product_id'] : null;
if (!$product_id) {
    die("Product ID is missing!");
}



$sql = "SELECT * FROM product WHERE product_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found!");
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title><?php echo $product['product_name']; ?> - Product Details</title>
    <link rel="stylesheet" href="product_style.css">
    <link rel="stylesheet" href="homepage.css">
    <style>
        .header {
            margin-bottom: 20px;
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
        <a href=""><i class="fas fa-question-circle"></i> Help</a>
        <a href="login.php">Login</a>
        <a href="sign_up.php">Sign Up</a>
      </div>
    </div>
  
    <div class="main-header">
      <div class="logo-container">
        <div class="logo-pic">
          <img src="./images/Screenshot 2025-04-26 093917.png" alt="AgriByte Logo">
        </div>
      </div>
  
      <div class="search-cart-wrapper">
        <div class="search-container">
          <input type="text" placeholder="Search here">
          <button class="search-btn">Search</button>
        </div>
        <div class="cart-container">
          <a href="LOGIN.php"><i class="fas fa-shopping-cart"></i></a>
        </div>
      </div>
    </div>
  </header>  

  

<div class="container">
    <div class="left">
        <img id="main-img" src="<?php echo $product['image_url']; ?>" alt="Product" />
        <div class="thumbnails">
            <?php
            // Assuming product images are stored in a separate table or a JSON field
            if (isset($product['images'])) {
    $images = json_decode($product['images'], true);
    foreach ($images as $image) {
        echo "<img src='$image' onclick='changeImage(this.src)' />";
    }
}

            ?>
        </div>
    </div>

    <div class="right">
        <div class="product-title"><?php echo $product['product_name']; ?></div>
        
        <div class="price">₱<?php echo number_format($product['price'], 2); ?> 
            
        </div>

        <div class="shipping">
            
            <strong>Shipping Fee:</strong> ₱0 - ₱36
        </div>

        

        <div class="quantity">
            <label for="qty">Quantity:</label>
            <input type="number" id="qty" value="1" min="1" /> <span class="old-price"><?php echo $product['stock']?></span>
        </div>

        <div class="btns">
            <a href="login.php"><button class="add">Add to Cart</button></a>
            <a href="login.php"><button class="buy">Buy Now</button></a>
        </div>

        <div class="product-description" style="margin-top: 30px;">
            <h3>Description</h3>
            <p><?php echo $product['description']; ?></p>
        </div>

        <div class="product-specs" style="margin-top: 20px;">
        <h3>Specifications</h3>
        <ul>
          <li><strong>Product Type:</strong> <?php echo $product['product_type']; ?></li>
          <li><strong>Weight:</strong> <?php echo $product['weight']; ?></li>
          <li><strong>Origin:</strong> <?php echo $product['country']; ?></li>
          <li><strong>Packaging:</strong> <?php echo $product['packaging']; ?></li>
        </ul>
      </div>
    </div>
</div>
        <h3 style="text-align: center; margin-top: 40px;">Buy More Products</h3>
<?php 
    

    function get_products() {
        global $conn;
            $query = "SELECT product_id, product_name, price, image_url, description FROM product";
            $result = mysqli_query($conn, $query);
                if (!$result) {
                    die("Query failed: " . mysqli_error($conn)); // Handle query errors
                }
                $products = mysqli_fetch_all($result, MYSQLI_ASSOC);
                return $products;
    }

$products = get_products(); 
?>
  <div class="discover-products-container">
        
          <div class="discover-products-grid">
                <?php if (empty($products)): ?>
                    <p>No products available.</p>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product-item">
                            <a href="product-details.php?product_id=<?php echo htmlspecialchars($product['product_id']); ?>">
                                <?php if (!empty($product['image_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                                <?php else: ?>
                                    <img id="page-product" src="./product_pics/placeholder.jpg" alt="No Image" >
                                <?php endif; ?>
                                </a>
                                <p><?php echo htmlspecialchars($product['product_name']); ?></p>
                                <p>₱<?php echo htmlspecialchars(number_format($product['price'], 2)); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
          </div>
   </div>


<script>
    function changeImage(src) {
        document.getElementById('main-img').src = src;
    }
</script>
</body>