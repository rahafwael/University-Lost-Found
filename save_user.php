<?php

$conn = mysqli_connect("localhost", "root", "", "lost_found_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


$name = $_POST['full_name'];
$email = $_POST['email'];
$pass = $_POST['password'];


$sql = "INSERT INTO user (full_name, email, password) VALUES ('$name', '$email', '$pass')";

if (mysqli_query($conn, $sql)) {
    echo "Account created successfully! <a href='login.php'>Go to Login</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>