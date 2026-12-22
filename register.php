<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/register.css">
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
        <!--
        <div class="nav-button">
            <a href="login.php"><button class="btn white-btn" id="loginBtn">Sign In</button></a>
            <a href="register.php"><button class="btn white-btn" id="loginBtn">Sign Up</button></a>
        </div>-->
        <div class="nav-menu-btn">
            <i class="bx bx-menu"></i>
        </div>
    
 
       
      

<!----------------------------- Form box ----------------------------------->    
    <div class="form-box">
       
        <!------------------- register form -------------------------->

        <div class="login-container" id="login">
            <div class="top">
                <span>have an account? <a href="login.php">Sign in</a></span>
                <header>Register</header>
            </div>
            <form action="register.php" method="post">
            <div class="input-box">
                <label for="firstname"></label>
                <input type="text" class="input-field" placeholder="Firstname" required name="firstname" id="firstname"> 
                <i class="bx bx-user"></i>
            </div>
            <div class="input-box">
                <label for="lastname"></label>
                <input type="text" class="input-field" placeholder="Lastname" required name="lastname" id="lastname">
                <i class="bx bx-user"></i>
            </div>
            <div class="input-box">
                <label for="email"></label>
                <input type="email" class="input-field" placeholder="Email" required name="email" id="email">
                <i class='bx bx-envelope icon'></i>
            </div>
            <div class="input-box">
                <label for="contact"></label>
                <input type="tel" class="input-field" placeholder="Contact Number" required name="contact" id="contact" minlength="6" maxlength="12">
                <i class='bx bx-envelope icon'></i>
            </div>
                <div class="input-box">
                <label for="password"></label>
                <input type="password" class="input-field" placeholder="Password" required name="password" id="password" minlength="8" maxlength="25"> 
                <i class="bx bx-lock-alt"></i>
            </div>
            <div class="view_pass">
            <span class="toggle-password" id="togglePassword">👁️</span>
            </div>
            <div class="input-box">
                <input type="submit" class="submit" value="Register" name="submit">
            </div>
           
        </div>
    </div>
    </form>
    <?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../Cravebakebynisa_hostinger/PHPMailer/src/Exception.php';
require '../Cravebakebynisa_hostinger/PHPMailer/src/PHPMailer.php';
require '../Cravebakebynisa_hostinger/PHPMailer/src/SMTP.php';

// Database connection
include('configrc.php');

if (isset($_POST["submit"])) {
    $firstname = $conn->real_escape_string(trim($_POST["firstname"]));
    $lastname = $conn->real_escape_string(trim($_POST["lastname"]));
    $contact = $conn->real_escape_string($_POST["contact"]);
    $email = $conn->real_escape_string(trim($_POST["email"]));
    $password = $conn->real_escape_string(trim($_POST["password"]));

    // Validation for first name and last name (no numbers allowed)
    if (preg_match('/\d/', $firstname)) {
        echo "<script>alert('First name cannot contain numbers!');</script>";
        exit;
    }

    if (preg_match('/\d/', $lastname)) {
        echo "<script>alert('Last name cannot contain numbers!');</script>";
        exit;
    }

    // Validation for contact number (only numbers allowed)
    if (!preg_match('/^[0-9]+$/', $contact)) {
        echo "<script>alert('Contact number can only contain numbers!');</script>";
        exit;
    }

    // Check if the user already exists
    $check_query = mysqli_query($conn, "SELECT * FROM login WHERE email = '$email'");
    $rowCount = mysqli_num_rows($check_query);

    if (!empty($firstname) && !empty($lastname) && !empty($email) && !empty($password)) {
        if ($rowCount > 0) {
            echo "<script>alert('User with email already exists!');</script>";
        } else {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

             // Insert user details and time registered into the database
             $result = mysqli_query($conn, 
             "INSERT INTO login (firstname, lastname, contact, email, password, status, created_at) 
             VALUES ('$firstname', '$lastname', '$contact', '$email', '$password_hash', 0, NOW())");

            if ($result) {
                // Generate OTP and store expiration time (10 minutes from now)
                $otp = rand(100000, 999999);
                $_SESSION['otp'] = $otp;
                $_SESSION['mail'] = $email;
                $_SESSION['otp_time'] = time() + (10 * 60); // OTP expires in 10 minutes

                // Send OTP email
                require "../Cravebakebynisa_hostinger/Mail/phpmailer/PHPMailerAutoload.php";
                $mail = new PHPMailer;

                $mail->isSMTP();
                $mail->SMTPDebug = 0;
                $mail->Host = 'smtp.gmail.com'; // SendGrid SMTP server
                $mail->SMTPAuth = true;
                $mail->Username = 'craveandbakebynisa@gmail.com'; 
                $mail->Password = 'YOUR_APP_PASSWORD'; // Your SendGrid API key as password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = 465;

                // Recipient
                $mail->setFrom('craveandbakebynisa@gmail.com', 'Crave and Bake by Nisa');
                $mail->addAddress($email); // User's email

                $mail->isHTML(true);
                $mail->Subject = "Your verification code";
                $mail->Body = "<p>Dear $firstname,</p>
                <h3>Your OTP verification code is $otp</h3>
                <p>This OTP will expire in 10 minutes.</p>
                <br><br>
                <p>With regards,</p>
                Crave and Bake By Nisa";

                if (!$mail->send()) {
                    echo "<script>alert('Register Failed, Invalid Email');</script>";
                } else {
                    echo "<script>alert('Register Successfully, OTP sent to $email'); window.location.replace('verification.php');</script>";
                }
            } else {
                echo "<script>alert('Registration Failed. Please try again.');</script>";
            }
        }
    } else {
        echo "<script>alert('All fields are required.');</script>";
    }
}
?>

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