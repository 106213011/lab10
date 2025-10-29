<?php
session_start();
require_once("settings.php");

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    echo "Invalid login";
    //header("Location: login.php");
    //exit();
}

$conn = mysqli_connect($host, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$user = $_SESSION['username'];
$query = "SELECT * FROM user WHERE username = '$user'";
$result = mysqli_query($conn, $query);
$user_data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
</head>
<body>
    <h2>Welcome, <?php echo $user_data['username']; ?>!</h2>
    <p><strong>Username:</strong> <?php echo $user_data['username']; ?></p>
    <p><strong>Email:</strong> <?php echo $user_data['email']; ?></p>

    <hr>
    <h3>Edit Profile</h3>
    <form method="post" action="update_profile.php">
        <label for="email">New Email:</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required>
        <input type="submit" value="Update Email">

    </form>

    <!-- <a href="logout.php">Logout</a> -->
</body>
</html>
