<?php
include('db_config.php');

if(isset($_POST['register'])){
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $pass = $_POST['password']; // In a real project, we should encrypt this.

    $sql = "INSERT INTO user (full_name, email, password) VALUES ('$name', '$email', '$pass')";

    if(mysqli_query($conn, $sql)){
        echo "Registration successful! <a href='login.php'>Login here</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>