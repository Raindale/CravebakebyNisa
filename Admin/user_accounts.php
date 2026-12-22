<?php

include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
    header('location:admin_login.php');
};

if(isset($_GET['delete']))
{
    $delete_id = $_GET['delete'];
    $delete_order = $conn->prepare("DELETE FROM `user` WHERE id = ?");
    $delete_order->execute([$delete_id]);
    header('location:user_accounts.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User accounts</title>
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

    <h1 class="heading">User Accounts</h1>


    <div class="box-container">

        

        <?php
            $select_accounts = $conn->prepare("SELECT * FROM `user`");
            $select_accounts->execute();
            if($select_accounts->rowCount()> 0)
            {
                while($fetch_accounts = $select_accounts->fetch(PDO::FETCH_ASSOC))
                {
        ?>

        <div class="box">
            <p>User id : <span><?= $fetch_accounts['id']; ?></span></p>
            <p>Username : <span><?= $fetch_accounts['name']; ?></span></p>
            <p>email : <span><?= $fetch_accounts['email']; ?></span></p>
            <a href="user_accounts.php?delete=<?= $fetch_accounts['id']; ?>" 
            onlick="return confirm('Delete this account?')" class="delete-btn">Delete</a>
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