<?php

session_start();
require_once('configrc.php'); // Include your DB configuration here

// Check if user is logged in and is the admin
if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'admin') {
    header('Location: login.php'); // Redirect to login page if not the admin
    exit;
}

// Database connection
include ('configrc.php');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch total sales
$sql = "SELECT SUM(total_amount) AS total_sales, COUNT(id) AS total_orders FROM sales WHERE order_status = 'completed'";
$result = $conn->query($sql);
$totalSales = 0;
$totalOrders = 0;

if ($result && $row = $result->fetch_assoc()) {
    $totalSales = $row['total_sales'];
    $totalOrders = $row['total_orders'];
}

// Fetch sales data for detailed report (optional)
$detailSql = "SELECT id, order_id, total_amount, order_status, created_at FROM sales ORDER BY created_at DESC";
$detailResult = $conn->query($detailSql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report</title>
    <link rel="stylesheet" href="styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Styling for the report page */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            padding: 20px;
        }
        .report-container {
            width: 80%;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .report-header {
            text-align: center;
        }
        .report-header h2 {
            margin: 0;
        }
        .stats {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 1.2em;
        }
        .stats div {
            padding: 10px;
            background-color: #28a745;
            color: white;
            border-radius: 5px;
        }
        .sales-details {
            margin-top: 30px;
        }
        .sales-details table {
            width: 100%;
            border-collapse: collapse;
        }
        .sales-details th, .sales-details td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .sales-details th {
            background-color: #f8f8f8;
        }
        .sales-details td {
            background-color: #fff;
        }
    </style>
</head>
<body>

<div class="report-container">
    <div class="report-header">
        <h2>Sales Report</h2>
    </div>

    <!-- Display Total Sales and Total Orders -->
    <div class="stats">
        <div>Total Sales: ₱<?= number_format($totalSales, 2) ?></div>
        <div>Total Orders: <?= $totalOrders ?></div>
    </div>

    <!-- Display Sales Details -->
    <div class="sales-details">
        <h3>Sales Details</h3>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Total Amount</th>
                    <th>Order Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($detailResult->num_rows > 0) {
                    while ($row = $detailResult->fetch_assoc()) {
                        $formattedAmount = number_format($row['total_amount'], 2);
                        $formattedDate = date("F j, Y, g:i a", strtotime($row['created_at']));
                        echo "<tr>
                                <td>{$row['order_id']}</td>
                                <td>₱{$formattedAmount}</td>
                                <td>{$row['order_status']}</td>
                                <td>{$formattedDate}</td>
                            </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No sales data found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
