<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - University Lost & Found</title>
</head>
<body>
    <form action="check_login.php" method="POST">
        <h2>User Login</h2>
        <p>Please enter your university credentials to continue.</p>
        
        <label>University Email:</label><br>
        <input type="email" name="email" placeholder="example@najah.edu" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" placeholder="Enter password" required><br><br>
        
        <button type="submit">Login</button>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </form>
</body>
</html>