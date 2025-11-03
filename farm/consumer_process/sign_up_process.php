<?php
echo "sign_up_process.php is running!<br>";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phonenumber = $_POST['phonenumber'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];
    // New image upload fields
    $profileImage = $_FILES['profile_image']; //get the file

    if (empty($firstname) || empty($lastname) || empty($email) || empty($phonenumber)
        || empty($password) || empty($confirmpassword)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirmpassword) {
        $error = "Passwords do not match.";
    }
    // Image validation and handling
    elseif ($profileImage['error'] != UPLOAD_ERR_OK) {
        $error = "Error uploading profile image: " . $profileImage['error'];
         if($profileImage['error'] == UPLOAD_ERR_NO_FILE){
            $error = "Please select a profile image";
        }
    } elseif ($profileImage['size'] > 2 * 1024 * 1024) { // 2MB limit
        $error = "Profile image size exceeds 2MB.";
    } else {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) {
            if(!mkdir($targetDir, 0777, true)){
                 $error = "Failed to create upload directory.";
            }
           
        }


        $imageName = basename($profileImage["name"]);
        $targetFilePath = $targetDir . time() . "_" . $imageName;
        $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        $allowedTypes = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($profileImage["tmp_name"], $targetFilePath)) {
                $imagePathForDb = 'uploads/' . time() . "_" . $imageName;; // Path for database
            } else {
                $error = "Failed to move uploaded file.";
            }
        } else {
            $error = "Invalid file type. Allowed types are JPG, JPEG, PNG, GIF, WEBP.";
        }
    }

    if (!isset($error)) {
        $firstname = mysqli_real_escape_string($conn, $firstname);
        $lastname = mysqli_real_escape_string($conn, $lastname);
        $email = mysqli_real_escape_string($conn, $email);
        $phonenumber = mysqli_real_escape_string($conn, $phonenumber);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

       

        $check_email_sql = "SELECT email FROM consumer WHERE email = '$email'";
        $check_email_result = mysqli_query($conn, $check_email_sql);

        if (mysqli_num_rows($check_email_result) > 0) {
            $error = "Email address already exists.";
            echo 'Email already use';
        } else {
            $insert_sql = "INSERT INTO consumer (first_name, last_name, email, phone_number, password, profile_image) VALUES ('$firstname', '$lastname', '$email', '$phonenumber', '$hashed_password', '$imagePathForDb')"; //added image path

            if (mysqli_query($conn, $insert_sql)) {
                session_start();
                $_SESSION['registration_success'] = "Registration successful! You can now log in.";
                header("Location: ../login.php");
                exit();
            } else {
                $error = "Error during registration: " . mysqli_error($conn);
            }
        }
    }

    if (isset($error)) {
        session_start();
        $_SESSION['signup_error'] = $error;
        header("Location: ../sign_up.php");
        exit();
    }

    mysqli_close($conn);
} else {
    header("Location: ../sign_up.php");
    exit();
}
