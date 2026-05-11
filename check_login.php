<?php
include('db_config.php');
session_start();

if(isset($_POST['email'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];

   
    $sql = "SELECT * FROM user WHERE email = '$email' AND password = '$pass'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        
      
        header("Location: dashboard.php");
    } else {
        echo "Invalid email or password! <a href='login.php'>Try again</a>";
    }
}
?>