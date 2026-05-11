<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Item - University Lost & Found</title>
</head>
<body>
    <h2>Report a Lost or Found Item</h2>
    <form action="process_item.php" method="POST">
        <label>Item Title:</label><br>
        <input type="text" name="title" placeholder="e.g. Black Wallet" required><br><br>
        
        <label>Description:</label><br>
        <textarea name="description" rows="4" required></textarea><br><br>
        
        <label>Location:</label><br>
        <input type="text" name="location" placeholder="e.g. IT Faculty, Lab 3" required><br><br>
        
        <label>Category:</label><br>
        <select name="category">
            <option value="Electronics">Electronics</option>
            <option value="Cards/IDs">Cards/IDs</option>
            <option value="Keys">Keys</option>
            <option value="Books">Books</option>
            <option value="Other">Other</option>
        </select><br><br>
        
        <label>Status:</label><br>
        <input type="radio" name="status" value="Lost" checked> Lost
        <input type="radio" name="status" value="Found"> Found<br><br>
        
        <button type="submit" name="submit_item">Post Item</button>
    </form>
    <br>
    <a href="dashboard.php">Back to Dashboard</a>
</body>
</html>