<?php
session_start();

require_once('db_conn/db_connection.php');

// Check if the farmer is logged in
if (!isset($_SESSION['famer_id'])) {
    header("Location: login_seller_centre.php");
    exit;
}

// Fetch categories from the database
// New product insert
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['update_id'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $imagePath = "";
    $category_id = intval($_POST['category_id']); // Get category ID
    $stock = intval($_POST['stock']); // Get stock quantity

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

        $imageName = basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . time() . "_" . $imageName;
        $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        $allowedTypes = array('jpg', 'jpeg', 'png', 'gif','webp');
        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                $imagePath = $targetFilePath;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO product (name, description, Price, image_url, famer_id, category_id, stock) VALUES (?, ?, ?, ?, ?, ?, ?)"); // Added category_id and stock
    $farmer_id = $_SESSION['famer_id'];
    $stmt->bind_param("ssdssii", $name, $description, $price, $imagePath, $farmer_id, $category_id, $stock); // Bind category_id and stock
    $stmt->execute();
    $stmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Get all products with category and farmer name
$products = $conn->query("SELECT product.*, farmer.first_name, farmer.last_name, category.category_name AS category_name
                           FROM product 
                           INNER JOIN farmer ON product.famer_id = farmer.famer_id
                           INNER JOIN category ON product.category_id = category.category_id");

// Get product for editing
$editProduct = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM product WHERE id = $id");
    $editProduct = $res->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<link rel="stylesheet" href="style.css">
<head>
    <title>Manage Products</title>
    <style>
        body {
            font-family: Arial;
            padding: 20px;
        }

        .product {
            border: 1px solid #ccc;
            padding: 10px;
            margin: 10px 0;
            display: flex;
            gap: 10px;
        }

        .product img {
            max-width: 150px;
            height: auto;
        }

        .product-info {
            flex-grow: 1;
        }

        .actions a {
            margin-right: 10px;
            text-decoration: none;
            color: blue;
        }
    </style>
</head>
<body>

<div class="centered-container">
    <h2><?= $editProduct ? 'Edit Product' : 'Upload New Product' ?></h2>

    <form method="POST" enctype="multipart/form-data">
        <?php if ($editProduct): ?>
            <input type="hidden" name="update_id" value="<?= $editProduct['id'] ?>">
            <input type="hidden" name="current_image" value="<?= htmlspecialchars($editProduct['image']) ?>">
        <?php endif; ?>
        <label>Product Name:</label><br>
        <input type="text" name="name" required value="<?= $editProduct['name'] ?? '' ?>"><br><br>

        <label>Description:</label><br>
        <textarea name="description" required><?= $editProduct['description'] ?? '' ?></textarea><br><br>

        <label>Price:</label><br>
        <input type="number" name="price" step="0.01" required value="<?= $editProduct['Price'] ?? '' ?>"><br><br>

        <label>Category:</label><br>
        <select name="category_id" required>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['category_id'] ?>" <?= ($editProduct['category_id'] ?? '') == $category['category_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['category_name']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Stock:</label><br>
        <input type="number" name="stock" required value="<?= $editProduct['stock'] ?? '' ?>"><br><br>

        <label>Product Image:</label><br>
        <input type="file" name="image" accept="image/*"><br>
        <?php if (!empty($editProduct['image'])): ?>
            <img src="<?= htmlspecialchars($editProduct['image']) ?>" width="100"><br>
        <?php endif; ?>
        <br>

        <input type="submit" value="<?= $editProduct ? 'Update Product' : 'Upload Product' ?>">
    </form>
</div>
<hr>

<h2>All Products</h2>

<?php while ($row = $products->fetch_assoc()): ?>
    <div class="product">
        <?php if (!empty($row['image_url'])): ?>
            <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="Product Image">
        <?php endif; ?>
        <div class="product-info">
            <h3><?= htmlspecialchars($row['name']) ?></h3>
            <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
            <p>Price: $<?= number_format($row['price'], 2) ?></p>
            <p>Farmer Name: <?= htmlspecialchars($row['first_name'] . " " . $row['last_name']) ?></p>
            <p>Category: <?= htmlspecialchars($row['category_name']) ?></p>
            <p>Stock: <?= htmlspecialchars($row['stock']) ?></p>
            <div class="actions">
                <a href="?edit=<?= $row['id'] ?>">Edit</a>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
            </div>
        </div>
    </div>
<?php endwhile; ?>

</body>
</html>
