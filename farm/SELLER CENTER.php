<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $identifier = $_POST['identifier']; // could be email/phone/username
    $password = $_POST['password'];

    // Check by email (you can expand this to check by username/phone too)
    $stmt = $conn->prepare("SELECT * FROM farmer WHERE email = ?");
    $stmt->bind_param("s", $identifier);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $farmer = $result->fetch_assoc();

        // Assuming password is stored as plain text (not secure); update with password_verify() if hashed
        if ($farmer['password'] === $password) {
            $_SESSION['farmer_id'] = $farmer['farmer_id'];
            $_SESSION['farmer_name'] = $farmer['first_name'];
            echo "<script>alert('Login successful'); window.location.href='seller-dashbord.php';</script>";
        } else {
            echo "<script>alert('Incorrect password');</script>";
        }
    } else {
        echo "<script>alert('No account found with that email');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopee Seller Centre</title>
    <link rel="stylesheet" href="SELLER CENTER.css">
</head>
<body>
    <header class="header">
        <div class="logo">AgriByte <span>Seller Centre</span></div>
    </header>

    <main class="container">
        <section class="left-section">
            <h1>Be a Power Seller</h1>
            <p>Manage your shop efficiently on AgriByte with our AgriByte Seller Centre</p>
            <img src="images/Store.jpg" alt="Store Illustration">
        </section>

        <section class="right-section">
            <div class="login-box">
                <form method="POST" action="">
                    <input type="text" name="identifier" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <button type="submit" class="login-btn">LOG IN</button>
                    <div class="extras">
                        <a href="#">Forgot Password</a>
                        <a href="#">Log In with Phone Number</a>
                    </div>
                    <div class="social-login">
                        <button class="fb-btn">Facebook</button>
                        <button class="google-btn">Google</button>
                    </div>
                    <div class="new">
                        <p>New to AgriByte? <a href="SIGNUP.php">Sign Up</a></p>
                    </div>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
