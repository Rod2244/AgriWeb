<?php
session_start();

require_once '../db.php';

// Debugging: Print the contents of $_POST
//echo "<pre>";  // For better formatting
//print_r($_POST);
//print_r($_FILES);
//echo "</pre>";
//exit; // Stop here to inspect the output

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Sanitize and validate input data
    $id = intval($_POST['update_id']);
    $first_name = $conn->real_escape_string($_POST['first_name']);
    $last_name = $conn->real_escape_string($_POST['last_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password']; // Get the password from the form
    $phone_number = $conn->real_escape_string($_POST['phone']);

    // 2. Basic validation (you should add more robust validation)
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($phone_number)) {
        echo "All fields are required.";
        exit;
    }

    // 3. Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); // Use password_hash()

    // 4. Image handling
    $profile_image_path = ''; // Initialize to empty string
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $file_name = $_FILES['profile_image']['name'];
        $file_size = $_FILES['profile_image']['size'];
        $file_tmp_name = $_FILES['profile_image']['tmp_name'];
        $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Validate file extension
        if (in_array($file_extension, $allowed_extensions)) {
            // Validate file size (e.g., max 2MB)
            if ($file_size <= 2 * 1024 * 1024) { // 2MB in bytes
                $upload_dir = 'uploads/'; // Relative path from the current script's location.  No leading slash
                $full_upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/' . $upload_dir; // Full server path
                if (!is_dir($full_upload_dir)) {
                    if(!mkdir($full_upload_dir, 0755, true)) {
                         echo "Failed to create directory: " . $full_upload_dir;
                         exit;
                    }
                   
                }
                $new_file_name = uniqid() . '.' . $file_extension; // Unique filename
                $profile_image = $upload_dir . $new_file_name; // Relative path for database storage
                $full_file_path = $_SERVER['DOCUMENT_ROOT'] . '/' . $profile_image;

                if (move_uploaded_file($file_tmp_name, $full_file_path)) {
                    // File uploaded successfully, $profile_image_path is ready for the database
                } else {
                    echo "Error uploading file.";
                    exit;
                }
            } else {
                echo "File size too large (max 2MB allowed).";
                exit;
            }
        } else {
            echo "Invalid file type. Allowed types: jpg, jpeg, png, gif, webp.";
            exit;
        }
    }
    // If no image is uploaded, $profile_image_path will remain an empty string,
    // and the database will not be updated with a new image path.

    // 5. Prepare and execute the SQL statement
    //    The query now includes profile_image_path.  We use a COALESCE expression
    //    to avoid overwriting an existing path with an empty string if no new image was uploaded.
    $sql = "UPDATE consumer SET 
            first_name = ?, 
            last_name = ?, 
            email = ?, 
            password = ?, 
            phone_number = ?,
            profile_image = COALESCE(?, profile_image)
            WHERE consumer_id = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    // 6. Bind parameters
    $stmt->bind_param("ssssssi", $first_name, $last_name, $email, $hashed_password, $phone_number, $profile_image, $id); // Bind the hashed password and image path

    // 7. Execute the statement
    if ($stmt->execute()) {
        $message = "Profile updated successfully!";
        //  IMPORTANT:  Use echo to output the JavaScript alert
        echo "<script>alert('" . htmlspecialchars($message, ENT_QUOTES) . "'); window.location.href = '../consumer_profile.php';</script>";
        exit;
    } else {
        echo "Error updating profile: " . $stmt->error;
    }

    // 8. Close the statement
    $stmt->close();
}
