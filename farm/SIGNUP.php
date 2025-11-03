<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $phone_number = $_POST['phone_number'];
    $email = $_POST['email'];
    $password = $_POST['password']; // Optional: hash with password_hash()
    $postal_code = $_POST['postal_code'];
    $permit_number = $_POST['permit_number'];
    $farm_name = $first_name . "'s Farm"; // Example default name
    $location = $_POST['location']; // Default, you can add field for this

    // Optionally: check if email already exists

    $stmt = $conn->prepare("INSERT INTO farmer (first_name, last_name, phone_number, email, farm_name, location, permit_number, postal_code, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssissssss", $first_name, $last_name, $phone_number, $email, $farm_name, $location, $permit_number, $postal_code, $password);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful! Please login.'); window.location.href='SELLER CENTER.php';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"/>
  <link rel="stylesheet" href="SIGNUP.css" />
  <title>AgriByte Signup</title>
</head>
<body>
  <div class="form-container">
    <h1 class="logo">AgriByte</h1>
    <p class="voucher">Sign up now and get free shipping voucher</p>

    <form class="signup-form" method="POST" action="">
      <div class="row">
        <div class="field">
          <label for="firstname">First Name</label>
          <input type="text" id="firstname" name="first_name" placeholder="Enter your first name" required />
        </div>
        <div class="field">
          <label for="lastname">Last Name</label>
          <input type="text" id="lastname" name="last_name" placeholder="Enter your last name" required />
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" required />
        </div>
        <div class="field">
          <label for="phonenumber">Phone Number</label>
          <input type="tel" id="phonenumber" name="phone_number" placeholder="Enter your phone number" required />
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label for="farm_name">Farm Name</label>
          <input id="farm_name" name="farm_name" placeholder="Enter your farm name" required />
        </div>
        <div class="field">
          <label for="location">Location</label>
          <input id="location" name="location" placeholder="Enter your location" required />
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label for="postal_code">Postal Code</label>
          <input id="postal_code" name="postal_code" placeholder="Enter your postal code" required />
        </div>
        <div class="field">
          <label for="permit_number">Permit Number</label>
          <input id="permit_number" name="permit_number" placeholder="Enter your permit number" required />
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your password" required />
        </div>
        <div class="field">
          <label for="confirmpassword">Confirm Password</label>
          <input type="password" id="confirmpassword" placeholder="Confirm your password" required />
        </div>
      </div>

      

      <button type="submit" class="submit-btn">Sign Up</button>
    </form>

    <footer>
      <p>By signing up, you agree to AgriByte’s <a href="#">Terms of Service</a>.</p>
      <p>Already have an account? <a href="SELLER CENTER.php">Login</a></p>
    </footer>
  </div>
</body>
</html>
