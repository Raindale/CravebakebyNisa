<?php
include 'config.php';
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
$admin_id = $_SESSION['admin_id'];

// Check if the user is logged in
if (!isset($_SESSION['admin_id'])) 
{
    header('location:admin_login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Page</title>
    <script>
        // Detect if the page is loaded from the back/forward cache
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                // Reload the page
                window.location.reload();
            }
        });
    </script>
    <!--font awesome for icons-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<?php include 'admin_header.php' ?>

<section class="dashboard">

    <h1 class="heading">dashboard</h1>

    <div class="box-container">

        <div class="box">
             
            <h3>Pending Orders</h3>
            <p>Pendings</p>
            <a href="admin_orders.php?status=pending" class="btn">Pending</a>
        </div>

        <div class="box">
             
            <h3>Completed</h3>
            <p>Completed Orders</p>
            <a href="admin_orders.php?status=delivered" class="btn">Delivered</a>
        </div>

        <div class="box">
            <h3>Orders</h3>
            <p>Orders placed</p>
            <a href="admin_orders.php?status=paid" class="btn">Paid</a>
        </div>

        <div class="box">
         <h3>Products</h3>
         <p>Product Management</p>
         <a href="../admin.php" class="btn">see products</a>
      </div>

        <div class="box">
            <?php
              $select_users = $conn->prepare("SELECT * FROM `user`");
              $select_users ->execute();
              $number_of_users = $select_users->rowCount();
              ?>
            <h3><?= $number_of_users;?></h3>
            <p>Normal users</p>
            <a href="user_accounts.php" class="btn">See users</a>
        </div>

        <div class="box">
              <?php
              $select_admins = $conn->prepare("SELECT * FROM `admin`");
              $select_admins ->execute();
              $number_of_admins = $select_admins->rowCount();
           ?>
            <h3><?= $number_of_admins;?></h3>
            <p>Admin users</p>
            <a href="admin_accounts.php" class="btn">See admins</a>
        </div>

    </div>
</section>

<script src="admin_script.js"></script>
</body>
</html>