<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - University Lost & Found</title>
</head>
<body>
    <h2>Create New Account</h2>
    <form action="process_register.php" method="POST">
        <label>Full Name:</label><br>
        <input type="text" name="full_name" required><br><br>
        
        <label>University Email:</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit" name="register">Sign Up</button>
    </form>
</body>
</html>