<?php
session_start();
require_once('configrc.php'); // Include your DB configuration here

// Check if cart and amount are provided
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['amount']) && isset($_POST['status'])) {
    $amount = (float)$_POST['amount'];
    $status = $_POST['status'];
    $orderId = uniqid('order_'); // Generate a unique order ID
    $createdAt = date('Y-m-d H:i:s'); // Current timestamp

    // Database connection
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert the order into the sales table
    $stmt = $conn->prepare("INSERT INTO sales (order_id, total_amount, order_status, created_at) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdss", $orderId, $amount, $status, $createdAt);

    if ($stmt->execute()) {
        echo 'success'; // Respond with success
    } else {
        echo 'error'; // Respond with error
    }

    $stmt->close();
    $conn->close();
} else {
    echo 'invalid'; // Respond with invalid if POST data is missing
}
?>
