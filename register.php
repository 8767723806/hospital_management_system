<?php
include('includes/db_connect.php');

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // You can hash password here if needed
    $query = "INSERT INTO admin (username, password) VALUES ('$username', '$password')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo "Registration successful. <a href='index.php'>Login here</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!-- Simple HTML Form -->
<h2>Register New Admin</h2>
<form method="POST">
    <input type="text" name="username" placeholder="Choose Username" required><br><br>
    <input type="password" name="password" placeholder="Choose Password" required><br><br>
    <button type="submit" name="register">Register</button>
</form>
