<?php
$servername = "localhost"; // or your DB server
$username = "root"; // MySQL username
$password = ""; // MySQL password
$dbname = "bus_app";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get values from form
$name = $_POST['name'];
$pass = $_POST['password'];
$access = $_POST['access'];
$parent_mobile = isset($_POST['parent_mobile']) ? $_POST['parent_mobile'] : null;

// Encrypt password before storing
$hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

// Insert into DB
$sql = "INSERT INTO users (username, password, access_type, parent_mobile) 
        VALUES ('$name', '$hashed_pass', '$access', '$parent_mobile')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Registration Successful! Redirecting to login...'); window.location='login.html';</script>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
