<?php
session_start();

// Database connection (replace with your credentials)
$conn = new mysqli("localhost", "u355940643_Raindale", "YOUR_DB_PASSWORD", "u355940643_use");

if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'admin') {
    header('Location: login.php'); // Redirect to login page if not the admin
    exit;
}

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get total sales
$query = "SELECT SUM(total_amount) AS total_sales FROM sales WHERE order_status = 'completed'";
$result = $conn->query($query);
$row = $result->fetch_assoc();
$totalSales = $row['total_sales'] ?? 0; // Default to 0 if no sales found

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .admin-container {
            width: 80%;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .admin-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .admin-header h2 {
            margin: 0;
        }
        .total-sales {
            text-align: center;
            font-size: 1.5em;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .admin-links {
            display: flex;
            justify-content: space-around;
        }
        .admin-links a {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1.1em;
        }
        .admin-links a:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="admin-container">
    <div class="admin-header">
        <h2>Welcome, Admin</h2>
        <p>View total sales and manage your products</p>
    </div>

    <!-- Total Sales Section -->
    <div class="total-sales">
        <p><strong>Total Sales:</strong> ₱<?= number_format($totalSales, 2) ?></p>
    </div>

    <!-- Links to product management -->
    <div class="admin-links">
        <a href="admin.php">Product Management</a>
        <a href="sales_report.php">Sales Report</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

</body>
</html>
