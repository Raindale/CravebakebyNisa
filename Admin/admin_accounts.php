<?php

include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
    header('location:admin_login.php');
}

if(isset($_GET['delete']))
{
    $delete_id = $_GET['delete'];
    $delete_order = $conn->prepare("DELETE FROM `admin` WHERE id = ?");
    $delete_order->execute([$delete_id]);
    header('location:admin_accounts.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin accounts</title>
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



<section class="accounts">

    <h1 class="heading">Admin Accounts</h1>


    <div class="box-container">

        <div class="box">
            <p>Add new admin</p>
            <a href="admin_register.php" class="option-btn">Register a new admin</a>
        </div>

        <?php
            $select_accounts = $conn->prepare("SELECT * FROM `admin`");
            $select_accounts->execute();
            if($select_accounts->rowCount()> 0)
            {
                while($fetch_accounts = $select_accounts->fetch(PDO::FETCH_ASSOC))
                {
        ?>

        <div class="box">
            <p>User id : <span><?= $fetch_accounts['id']; ?></span></p>
            <p>Username : <span><?= $fetch_accounts['name']; ?></span></p>
            <div class="flex-btn">
                <a href="admin_accounts.php?delete=<?= $fetch_accounts['id']; ?>" 
                onlick="return confirm('Delete this account?')" class="delete-btn">Delete</a>
                <?php
                    if($fetch_accounts['id'] == $admin_id)
                    {
                        echo '<a href="admin_profile_update.php" class="option-btn">Update</a>';
                    }
                ?>
            </div>
        </div>

        <?php
                }
                    }
                    else
                    {
                            echo '<p class="empty">No accounts available</p>';
                    }
        ?>
    </div>
</section>

<script src="admin_script.js"></script>
</body>
</html>