<?php
include('db_config.php');
session_start();

if(isset($_POST['submit_item'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $loc = $_POST['location'];
    $cat = $_POST['category'];
    $status = $_POST['status'];

   
    $sql = "INSERT INTO items (title, description, location, category, status) 
            VALUES ('$title', '$desc', '$loc', '$cat', '$status')";

    if(mysqli_query($conn, $sql)){
        echo "Item reported successfully! <br>";
        echo "<a href='dashboard.php'>Return to Dashboard</a> or <a href='view_items.php'>View all items</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>