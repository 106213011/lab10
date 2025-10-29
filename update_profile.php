<?php
session_start();
require_once("settings.php");

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$user = $_SESSION['username'];
$new_email = trim($_POST['email']);

// Validate email format
if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
    die("❌ Invalid email format.");
}

// Update the user's email
$query = "UPDATE user SET email = '$new_email' WHERE username = '$user'";
$result = mysqli_query($conn, $query);

if ($result) {
    // Redirect back with success message
    header("Location: profile.php");
    exit();
} else {
    die("❌ Failed to update email: " . mysqli_error($conn));
}
?>
