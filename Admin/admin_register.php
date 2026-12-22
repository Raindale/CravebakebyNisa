<?php

include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
    header('location:admin_login.php');
};

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $pass = sha1($_POST['pass']);
    $pass = filter_var($pass, FILTER_SANITIZE_STRING);
    $cpass = sha1($_POST['cpass']);
    $cpass = filter_var($cpass, FILTER_SANITIZE_STRING);

    $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE name = ?");
    $select_admin->execute([$name]);

    if($select_admin->rowCount() > 0)
    {
        $message[] = 'Username already exist!';
    }
    else
    {
        if($pass !=$cpass)
        {
            $message[] = 'Password do not match';
        }
        else
        {
            $insert_admin = $conn->prepare("INSERT INTO `admin`(name, password) VALUES (?,?)");
            $insert_admin->execute([$name, $cpass]);
            $message[] = 'New admin registered successfully!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register</title>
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

<section class="form-container">
    <form action="" method="post">
          <h3>Register new admin</h3>
            <input type="text" name="name" required placeholder="Enter your username" maxlength="20" class="box" oninput="this.value = this.value.
            replace(/\s/g, '')">
            <input type="password" min="8" name="pass" required placeholder="Enter your password" maxlength="20" class="box" oninput="this.value = this.value.
            replace(/\s/g, '')">
            <input type="password" min="8" name="cpass" required placeholder="Confirm your password" maxlength="20" class="box" oninput="this.value = this.value.
            replace(/\s/g, '')">
            <input type="submit" value="register now" class="btn" name="register">
    </form>

</section>

<script src="admin_script.js"></script>
</body>
</html>