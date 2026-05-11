<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - University Lost & Found</title>
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['user_name']; ?>! 👋</h1>
    <p>You are now logged into the University Lost & Found System.</p>
    
    <hr>
    <h3>What would you like to do?</h3>
    <ul>
        <li><a href="add_item.php">Report a Lost/Found Item</a></li>
        <li><a href="view_items.php">Browse All Items</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>