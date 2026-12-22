<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../Cravebakebynisa_hostinger/PHPMailer/src/Exception.php';
require '../Cravebakebynisa_hostinger/PHPMailer/src/PHPMailer.php';
require '../Cravebakebynisa_hostinger/PHPMailer/src/SMTP.php';

include('configrc.php');

if (isset($_POST['submit'])) {
    $email = $conn->real_escape_string(trim($_POST['email']));

    // Check if email exists in the database
    $query = $conn->query("SELECT * FROM login WHERE email = '$email'");
    if ($query->num_rows > 0) {
        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['mail'] = $email;
        $_SESSION['otp_time'] = time() + (10 * 60); // OTP expires in 10 minutes

        // Send OTP email
        require "../Cravebakebynisa_hostinger/Mail/phpmailer/PHPMailerAutoload.php";
        $mail = new PHPMailer;

        $mail->isSMTP();
        $mail->SMTPDebug = 0;
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'craveandbakebynisa@gmail.com';
        $mail->Password = 'YOUR_APP_PASSWORD';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;

        $mail->setFrom('craveandbakebynisa@gmail.com', 'Crave and Bake by Nisa');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = "Password Reset OTP";
        $mail->Body = "<p>Your password reset OTP is <b>$otp</b>.</p>";

        if ($mail->send()) {
            echo "<script>alert('OTP sent to $email'); window.location.replace('reset_password.php');</script>";
        } else {
            echo "<script>alert('Failed to send OTP. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('Email not found. Please check and try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <style>
            body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f9f9f9;
            margin: 0;
             background-image: url('../images/pink.jpg');
    background-size: cover; 
    background-position: center; 
    background-repeat: no-repeat; 
    height: 100vh; 
        }

        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
            height: 170px;
        }

        #top {
            margin-bottom: 20px;
            font-size: 24px;
        }

        input[type="text"] {
            width: 110%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 24px;
        }

        button {
            background-color: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
            width: 100%;
        }

        button:hover {
            background-color: #0056b3;
        }

        #text{
            width: 250px;
            margin-top: 15px;
            height: 35px;
            font-size: 16px;
        }
        </style>
</head>
<body>
    <form action="forgot_password.php" method="POST">
        <label for="email" id="top">Enter your email:</label>
        <input type="email" name="email" required id="text">
        <button type="submit" name="submit">Send OTP</button>
    </form>
</body>
</html>
