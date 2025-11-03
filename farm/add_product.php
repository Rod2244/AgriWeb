<?php
session_start();
$conn = new mysqli("localhost", "root", "", "farmertoconsumers");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get POST values
    $product_name = $_POST["name"];
    $country = $_POST["country"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $imagePath = "";
    $productType = $_POST["product_type"];
    $weight = $_POST["weight"];
    $packaging = $_POST["packaging"];
    $farmer_id = $_SESSION['farmer_id'] ?? null;

    if (!$farmer_id) {
        echo "<script>alert('You must be logged in to add products.'); window.location.href='login.php';</script>";
        exit();
    }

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

    // Insert product
    $stmt = $conn->prepare("INSERT INTO product (farmer_id, price, product_name, stock, description, country, image_url, product_type, weight, packaging) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("idsissssss", $farmer_id, $price, $product_name, $stock, $description, $country, $imagePath, $productType, $weight, $packaging);

    if ($stmt->execute()) {
        echo "<script>alert('Product added successfully!'); window.location.href='MyProducts.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
