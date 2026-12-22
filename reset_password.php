
<?php
session_start();
include('configrc.php');

if (isset($_POST['verify_otp'])) {
    $otp = $_SESSION['otp'];
    $email = $_SESSION['mail'];
    $user_otp = trim($_POST['otp']);

    if ($otp == $user_otp && time() <= $_SESSION['otp_time']) {
        $_SESSION['verified'] = true;
        echo "<script>window.location.replace('set_new_password.php');</script>";
    } else {
        echo "<script>alert('Invalid or expired OTP');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <style>
            body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f9f9f9;
            margin: 0;
        }

        form {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }

        #top {
            margin-bottom: 20px;
            font-size: 24px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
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
        }
    </style>
</head>
<body>
    <form action="reset_password.php" method="POST">
        <label for="otp" id="top">Enter OTP:</label>
        <input type="text" name="otp" required id="text">
        <button type="submit" name="verify_otp">Verify OTP</button>
    </form>
</body>
</html>
