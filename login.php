<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bus_app";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$pass = $_POST['password'];

// Fetch user
$sql = "SELECT * FROM users WHERE username = '$name'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($pass, $row['password'])) {
        echo "<script>alert('Login Successful!'); window.location='home.html';</script>";
    } else {
        echo "<script>alert('Incorrect Password'); window.location='login.html';</script>";
    }
} else {
    echo "<script>alert('User not found'); window.location='login.html';</script>";
}

$conn->close();
?>
