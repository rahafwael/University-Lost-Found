<?php
include('db_config.php');
session_start();


$sql = "SELECT * FROM items ORDER BY item_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Browse Items - Lost & Found</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .status-lost { color: red; font-weight: bold; }
        .status-found { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <h2>All Reported Items</h2>
    <a href="dashboard.php">Back to Dashboard</a> | <a href="add_item.php">Report New Item</a>
    <br><br>

    <table>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Location</th>
            <th>Category</th>
            <th>Status</th>
        </tr>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $status_class = ($row['status'] == 'Lost') ? 'status-lost' : 'status-found';
                echo "<tr>";
                echo "<td>" . $row['title'] . "</td>";
                echo "<td>" . $row['description'] . "</td>";
                echo "<td>" . $row['location'] . "</td>";
                echo "<td>" . $row['category'] . "</td>";
                echo "<td class='$status_class'>" . $row['status'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No items found yet.</td></tr>";
        }
        ?>
    </table>
</body>
</html>