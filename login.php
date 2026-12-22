<?php
session_start();
include('configrc.php');


if (isset($_POST["submit"])) {
    // Sanitize and validate inputs
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = trim($_POST['password']);

    // Check if the email exists in the database
    $sql = $conn->query("SELECT * FROM login WHERE email = '$email'");
    if (!$sql) {
        die("Error in SELECT query: " . $conn->error);
    }

    if ($sql->num_rows > 0) {
        $fetch = $sql->fetch_assoc();
        $hashpassword = $fetch["password"];

        // Check if the account is verified
        if ($fetch["status"] == 0) {
            echo "<script>
                alert('Please verify your email account before login.');
            </script>";
        } elseif (password_verify($password, $hashpassword)) {
            // Save user details in session
            $_SESSION['email'] = $fetch['email'];


            echo "<script>
                alert('Login successful');
                window.location.replace('HEADLINE.php'); // Redirect to the landingpage
            </script>";
        } else {
            echo "<script>
                alert('Invalid email or password. Please try again.');
                window.location.replace('login.php');
            </script>";
        }
    } else {
        echo "<script>
            alert('Email does not exist. Please register.');
            window.location.replace('register.php');
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/login.css">
    <link rel="icon" href="images/LOGO.png">
    
</head>
<body>
<header class="header">
    <div class="logo">
        <img src="images/LOGO.png" alt="Logo">
        <!--<h1>Crave and Bake</h1>-->
    </div>
    <nav class="nav-links">
        <a href="HEADLINE.php" id="nav_button">Home</a>
       
        <a href="about_us.php">About Us</a>
        
        <div class="nav-menu-btn">
            <i class="bx bx-menu"></i>
        </div>
    
 
       
      

<!----------------------------- Form box ----------------------------------->    
    <div class="form-box">
        
        <!------------------- login form -------------------------->

        <div class="login-container" id="login">
            <div class="top">
                <span>Don't have an account? <a href="register.php">Sign Up</a></span>
                <header>Login</header>
            </div>
            <form action="login.php" method="post">
            <div class="input-box">
                <label for="email"></label>
                <input type="email" class="input-field" placeholder="Email" required name="email">
                <i class="bx bx-user"></i>
            </div>
            <div class="input-box">
            <label for="password"></label>
            <input type="password" class="input-field" id="password" placeholder="Password" required name="password">
            <i class="bx bx-lock-alt"></i>
            </div>
            <div class="view_pass">
            <span class="toggle-password" id="togglePassword">👁️</span>
            </div>
            <div class="input-box">
                <input type="submit" class="submit" value="Sign In" name="submit">
            </div>
            <div class="two-col">
                <div class="one">
                    <input type="checkbox" id="login-check">
                    <label for="login-check"> Remember Me</label>
                </div>
                <a href="Admin/admin_login.php">Admin panel</a>
                <div class="two">
                    <label><a href="forgot_password.php">Forgot password?</a></label>
                    
                </div>
            </div>
        </div>
    </div>
    </form>

    <script>
    const toggle = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    toggle.addEventListener('click', function () {
        // Toggle the type attribute
        const type = password.type === "password" ? "text" : "password";
        password.type = type;

        // Toggle the icon or text of the button
        this.textContent = type === "password" ? "👁️" : "👁️‍🗨️"; //  for hide,  for show
    });
</script>
    
</body>
</html>