<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"/>
  <link rel="stylesheet" href="sign_up.css" />
  <title> AgriByte Signup </title>
  <style>
    .error {
      color: red;
    }
    .success {
      color: green;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h1 class="logo">AgriByte</h1>
    <p class="voucher">Sign up now and get free shipping voucher</p>
     <?php
        if (isset($_SESSION['signup_error'])) {
            echo '<p class="error">' . $_SESSION['signup_error'] . '</p>';
            unset($_SESSION['signup_error']);
        }
        if (isset($_SESSION['registration_success'])) {
            echo '<p class="success">' . $_SESSION['registration_success'] . '</p>';
            unset($_SESSION['registration_success']);
        }
    ?>

    <form class="signup-form" method="POST" action="consumer_process/sign_up_process.php" enctype="multipart/form-data">
      <div class="row">
        <div class="field">
          <label for="firstname">First Name</label>
          <input type="text" id="firstname" name="firstname" placeholder="Enter your first name" required />
        </div>
        <div class="field">
          <label for="lastname">Last Name</label>
          <input type="text" id="lastname" name="lastname" placeholder="Enter your last name" required />
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" required />
        </div>
        <div class="field">
          <label for="phonenumber">Phone Number</label>
          <input type="tel" id="phonenumber" name="phonenumber" placeholder="Enter your phone number" required />
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" placeholder="Enter your password" required />
        </div>
        <div class="field">
          <label for="confirmpassword">Confirm Password</label>
          <input type="password" id="confirmpassword" name="confirmpassword" placeholder="Confirm your password" required />
        </div>
      </div>
      <div class="row">
            <div class="field">
                <label for="profile_image">Profile Image</label>
                <input type="file" id="profile_image" name="profile_image" accept="image/jpeg, image/jpg, image/webp, image/png, image/gif" required />
            </div>
        </div>

      <button type="submit" class="submit-btn">Sign Up</button>
    </form>

    <footer>
      <p>By signing up, you agree to AgriByte’s <a href="#">Terms of Service</a>.</p>
      <p>Already have an account? <a href="login.php">Login</a></p>
    </footer>
  </div>
  <script src="asd../js/sign_up.js"></script>
</body>
</html>
