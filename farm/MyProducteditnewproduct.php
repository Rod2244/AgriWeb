<?php
session_start();
$conn = new mysqli("localhost", "root", "", "farmertoconsumers");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Handle POST: update product
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $product_id = $_POST['product_id'];
  $name = $_POST['name'];
  $country = $_POST['country'];
  $description = $_POST['description'];
  $price = $_POST['price'];
  $stock = $_POST['stock'];
  $imagePath = ""; // Default image path
  $productType = $_POST["product_type"];
  $weight = $_POST["weight"];
  $packaging = $_POST["packaging"];

  // Handle image upload if an image was uploaded
  if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $targetDir = "uploads/";
    // Ensure the directory exists
    if (!is_dir($targetDir)) {
      mkdir($targetDir, 0755, true);
    }

    $filename = basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . uniqid() . "_" . $filename;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if file is a valid image
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check !== false) {
      // Move uploaded file to target directory
      if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        $imagePath = $targetFile;
      } else {
        die("Error uploading image.");
      }
    } else {
      die("File is not an image.");
    }
  } else {
    // If no new image uploaded, keep the current one
    $stmt = $conn->prepare("SELECT image_url FROM product WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $imagePath = $row['image_url'];
  }

  // Update product
  $stmt = $conn->prepare("UPDATE product SET product_name=?, country=?, description=?, price=?, stock=?, image_url=?, product_type=?, weight=?, packaging=? WHERE product_id=?");
  $stmt->bind_param("sssddssssi", $name, $country, $description, $price, $stock, $imagePath, $productType, $weight, $packaging, $product_id);

  if ($stmt->execute()) {
    header("Location: MyProducts.php");
    exit();
  } else {
    die("Error updating product: " . $stmt->error);
  }
}

// Handle GET: fetch product info
if ($_SERVER["REQUEST_METHOD"] == "GET") {
  if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    $stmt = $conn->prepare("SELECT * FROM product WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
      $row = $result->fetch_assoc();
    } else {
      die("Product not found.");
    }
  } else {
    die("No product ID provided.");
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Product - AgriByte</title>
  <link rel="stylesheet" href="MyProductaddnewproduct.css">
</head>
<body>
  <header class="header">
    <div class="logo">AgriByte <span>Seller Centre</span></div>
  </header>

  <div class="container">
    <aside class="sidebar">
      <h3>Filling Suggestion</h3>
      <ul>
        <li>Add images</li>
        <li>Add 25~100 characters for product name</li>
        <li>100+ characters for description</li>
        <li>Add brand info</li>
      </ul> 
    </aside>

    <main class="main-content">
      <div class="tabs">
        <button class="active">Edit Product Information</button>
      </div>

      <form class="product-form" method="POST" action="MyProducteditnewproduct.php" enctype="multipart/form-data">
        <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">

        <div class="form-group">
          <label for="name">Product Name</label>
          <input type="text" id="name" name="name" maxlength="100" value="<?php echo htmlspecialchars($row['product_name']); ?>" required>
        </div>

        <div class="form-group">
          <label for="country">Country of Origin</label>
          <input type="text" id="country" name="country" value="<?php echo htmlspecialchars($row['country']); ?>" required>
        </div>

        <div class="form-group">
          <label for="description">Product Description</label>
          <textarea id="description" name="description" maxlength="3000" required><?php echo htmlspecialchars($row['description']); ?></textarea>
          <div class="upload-info">Add Images (0/12)</div>
          <label>Product Image:</label><br>
          <input type="file" name="image" accept="image/*"><br>
          <?php if (!empty($row['image_url'])): ?>
            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="Current Image" style="max-width: 200px; margin-top: 10px;">
          <?php endif; ?>
        </div>

        <div class="form-group">
          <h2>Variation</h2>
        </div>

        <div class="form-group">
          <label class="form-label">Price <span class="required">*</span></label>
          <input type="number" class="form-input" name="price" step="0.01" value="<?php echo $row['price']; ?>" required>
        </div>

        <div class="form-group">
          <label class="form-label">Stock <span class="required">*</span></label>
          <input type="number" class="form-input" name="stock" value="<?php echo $row['stock']; ?>" required>
        </div>

        <div class="form-group">
          <label for="product_type">Product Type</label>
          <input type="text" id="product_type" name="product_type" value="<?php echo $row['product_type']; ?>" required>
        </div>

        <div class="form-group">
          <label for="weight">Weight</label>
          <input type="text" id="weight" name="weight" value="<?php echo $row['weight']; ?>" required>
        </div>

        <div class="form-group">
          <label for="packaging">Packaging</label>
          <input type="text" id="packaging" name="packaging" value="<?php echo $row['packaging']; ?>" required>
        </div>

        <div class="buttons">
          <button type="button" class="cancel" onclick="window.location.href='MyProducts.php'">Cancel</button>
          <button type="submit" class="save">Save Changes</button>
        </div>
      </form>
    </main>

    
  </div>
</body>
</html>
