<?php
include 'config.php';
session_start();

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Redirect to admin page if already logged in
if (isset($_SESSION['admin_id'])) {
    header('location:admin_page.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $pass = filter_var(sha1($_POST['pass']), FILTER_SANITIZE_STRING);

    $select_admin = $conn->prepare("SELECT * FROM `admin` WHERE name = ? AND password = ?");
    $select_admin->execute([$name, $pass]);

    $row = $select_admin->fetch(PDO::FETCH_ASSOC);

    if ($select_admin->rowCount() > 0) {
        $_SESSION['admin_id'] = $row['id'];
        header('location:admin_page.php');
    } else {
        $message[] = 'Incorrect username or password!';
    }

    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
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

<?php
   if(isset($message)){
      foreach($message as $message){
         echo '
         <div class="message">
            <span>'.$message.'</span>
            <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
         </div>
         ';
      }
   }
?>

    <section class="form-container">
        <form action="" method="post">
            <h3>Login now</h3>
            <!--<p>Default username = <span>admin</span> & password = <span>111</span></p>-->
            <input type="text" name="name" required placeholder="Enter your username" maxlength="20" class="box" oninput="this.value = this.value.
            replace(/\s/g, '')">
            <input type="password" name="pass" required placeholder="Enter your password" maxlength="20" class="box" oninput="this.value = this.value.
            replace(/\s/g, '')">
            <input type="submit" value="login" class="btn" name="login">
        </form>
    </section>
</body>
</html>