<?php

include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];

if (!isset($admin_id)) {
    header('location:admin_login.php');
    exit();
}

if (isset($_POST['update_payment'])) {
    $order_id = $_POST['order_id'];
    $payment_status = $_POST['payment_status'];
    $payment_status = filter_var($payment_status, FILTER_SANITIZE_STRING);
    $update_payment = $conn->prepare("UPDATE order_summary SET status = ? WHERE id = ?");
    $update_payment->execute([$payment_status, $order_id]);
    $message[] = 'Payment status updated!';
}

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $delete_order = $conn->prepare("DELETE FROM order_summary WHERE id = ?");
    $delete_order->execute([$delete_id]);

    header('location:admin_orders.php');
}

// Filter orders by status
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <!--font awesome for icons-->
    <script>
        // Detect if the page is loaded from the back/forward cache
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                // Reload the page
                window.location.reload();
            }
        });
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<?php include 'admin_header.php'; ?>

<section class="orders">

    <h1 class="heading">
        <?= $status_filter ? ucfirst($status_filter) . ' Orders' : 'All Orders'; ?>
    </h1>

    

    <div class="box-container">

        <?php
        // Build the query based on the status filter
        $query = "SELECT * FROM order_summary";
        if ($status_filter) {
            $query .= " WHERE status = ?";
            $stmt = $conn->prepare($query);
            $stmt->execute([$status_filter]);
        } else {
            $stmt = $conn->prepare($query);
            $stmt->execute();
        }

        if ($stmt->rowCount() > 0) {
            while ($fetch_orders = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>

        <div class="box">
            <p>Placed on: <span><?= htmlspecialchars($fetch_orders['order_date']); ?></span></p>
            <p>Name: <span><?= htmlspecialchars($fetch_orders['firstname'] . ' ' . $fetch_orders['lastname']); ?></span></p>
            <p>Email: <span><?= htmlspecialchars($fetch_orders['email']); ?></span></p>
            <p>Contact: <span><?= htmlspecialchars($fetch_orders['contact']); ?></span></p>
            <p>Address: <span><?= htmlspecialchars($fetch_orders['address']); ?></span></p>
            <p>Menu item: <span><?= htmlspecialchars($fetch_orders['menu_name']); ?></span></p>
            <p>Quantity: <span><?= htmlspecialchars($fetch_orders['quantity']); ?></span></p>
            <p>Total price: ₱ <span><?= htmlspecialchars($fetch_orders['total']); ?></span></p>
            <p>Reference number: <span><?= htmlspecialchars($fetch_orders['reference_number']); ?></span></p>
            <p>Payment method: <span><?= htmlspecialchars($fetch_orders['payment_method']); ?></span></p>
            <form action="" method="POST">
                <input type="hidden" name="order_id" value="<?= htmlspecialchars($fetch_orders['id']); ?>">
                <select name="payment_status" class="select">
                    <option selected disabled><?= htmlspecialchars($fetch_orders['status']); ?></option>
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                    <option value="delivered">Delivered</option>
                </select>
                <div class="flex-btn">
                    <input type="submit" value="Update" class="option-btn" name="update_payment">
                    <a href="admin_orders.php?delete=<?= htmlspecialchars($fetch_orders['id']); ?>" class="delete-btn" onclick="return confirm('Delete this order?');">Delete</a>
                </div>
            </form>
        </div>

        <?php
            }
        } else {
            echo '<p class="empty">No orders found</p>';
        }
        ?>

    </div>

</section>

<script src="admin_script.js"></script>
</body>
</html>
