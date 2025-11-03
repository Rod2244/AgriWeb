<?php
session_start();

require_once '../db.php';

if ($conn === false) {
  die("Database connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
  $email = $_POST['email'];
  $password = $_POST['password'];
  
  $sql = "SELECT consumer_id, password FROM consumer WHERE email = ?";
  $stmt = mysqli_prepare($conn, $sql);


  if ($stmt === false) {
    die("Error preparing statement: " . mysqli_error($conn));
  }

  mysqli_stmt_bind_param($stmt, "s", $email);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if ($result === false) {
    die("Error executing query: " . mysqli_error($conn));
  }

  if (mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);
    $hashed_password_from_db = $row['password'];
    $consumer_id = $row['consumer_id'];

    if (password_verify($password, $hashed_password_from_db)) {
      $_SESSION['consumer_id'] = $consumer_id;
      $_SESSION['email'] = $email;
      session_regenerate_id(true); // Prevent session fixation
      header("Location: ../consumer_page.php");
      exit();
    } else {
      $error_message = "Incorrect password.";
    }
  } else {
    $error_message = "No account found with that email address.";
  }

  if (isset($error_message)) {
    $_SESSION['login_error'] = $error_message;
    header("Location: ../login.php");
    exit();
  }

  mysqli_stmt_close($stmt);

} else {
  header("Location: ../login.php");
  exit();
}
