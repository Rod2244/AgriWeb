<?php
    session_start();
    if (isset($_SESSION['login_error'])) {
        echo '<p class="error">' . $_SESSION['login_error'] . '</p>';
        unset($_SESSION['login_error']);
        }
    if (isset($_SESSION['registration_success'])) {
        unset($_SESSION['registration_success']); 
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="login.css">
    <title>AgriByte Login</title>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo"> AgriByte</div>           
        </header>

        <form method="POST" action="consumer_process/login_process.php">
            <label for="email">Email</label>
            <input type="text" id="email" name="email" placeholder="Email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <a href="#" class="forgot">Forgot Password?</a>

            <button type="submit" class="login-btn">Log In</button>
            <a href="#" class="login-phone">Log In with Phone Number</a>

            <div class="divider">OR</div>
            <div class="social-login">
                <button class="google">
                <i class="fab fa-google"></i> Login with Google
            </button>
                <button class="facebook">
                <i class="fab fa-facebook"></i> Login with Facebook
            </button>

            </div>
        </form>

        <footer>
            <p>Don’t have an account? <a href="sign_up.php">Sign up</a></p>
        </footer>
    </div>
    <script src="../js/login.js"></script>
</body>
</html>




