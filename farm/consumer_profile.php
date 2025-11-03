<?php
session_start();

require_once 'db.php';

if (isset($_SESSION['consumer_id']) && isset($_SESSION['email'])) {
    $loggedInEmail = $_SESSION['email'];
    $consumer_id = $_SESSION['consumer_id']; // Get the consumer ID
} else {
    header("Location: login.php");
    exit();
}

// Fetch user data from the database
$sql = "SELECT first_name, last_name, email, phone_number, password FROM consumer WHERE consumer_id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("i", $consumer_id);
if (!$stmt->execute()) {
    die("Error executing statement: " . $stmt->error); // Added error handling
}
$result = $stmt->get_result();

if (!$result) {
    die("Error getting result: " . $stmt->error); // Added error handling
}


if ($result->num_rows == 1) {
    $consumer_data = $result->fetch_assoc();
} else {
    // Handle the case where the user data is not found (e.g., redirect, show an error)
    echo "User data not found!";
    exit(); //important
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Consumer Profile</title>
    <style>
        :root {
            --primary: #48ae4b;
            --secondary: #8BC34A;
            --dark: #5D8736;
            --accent: #4CAF50;
        }

        body {
            background-color: #f2f2f2;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        header {
            background-color: var(--primary);
            color: white;
            padding: 20px 30px;
            font-size: 24px;
            font-weight: bold;
        }

        .profile-container {
            max-width: 600px;
            margin: 40px auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        h2 {
            margin-bottom: 20px;
            color: var(--dark);
        }

        label {
            display: block;
            margin: 12px 0 5px;
            font-weight: bold;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            margin-top: 25px;
            padding: 12px 25px;
            background-color: var(--accent);
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        
        #exit-bttn {
            margin-top: 25px;
            padding: 12px 25px;
            background-color: red;
            border: none;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: var(--secondary);
        }
    </style>
</head>
<body>
    <header>Consumer Profile</header>

    <div class="profile-container">
        <h2>Edit Consumer Information</h2>
        <form action="consumer_process/update_cons_profile.php" method="POST">
            <input type="hidden" name="update_id" value="<?php echo $consumer_id; ?>">
            <label for="first-name">First Name</label>
            <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($consumer_data['first_name']); ?>" required />

            <label for="last-name">Last Name</label>
            <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($consumer_data['last_name']); ?>" required />

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($consumer_data['email']); ?>" required />

            <label for="password">Password</label>
            <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($consumer_data['password']); ?>" />

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($consumer_data['phone_number']); ?>" required />

            <button type="submit">Save</button>
        </form>
        <button id="exit-bttn"> Exit</button>
    </div>
<script>
    document.getElementById('exit-bttn').addEventListener('click', function() {
        window.location.href = 'consumer_page.php'; // Redirect to consumer profile
    });
</script>
</body>
</html>