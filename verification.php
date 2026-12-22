<?php
session_start();
include('configrc.php');

// Check if the form is submitted
if (isset($_POST["verify"])) {
    $otp = $_SESSION['otp'];          // Retrieve the OTP stored in the session
    $email = $_SESSION['mail'];       // Retrieve the user's email stored in the session
    $otp_code = trim($_POST['otp_code']);

    if ($otp != $otp_code) {
        echo "<script>alert('Invalid OTP code');</script>";
    } else {
        // Mark user as verified in the database
        $conn->query("UPDATE login SET status = 1 WHERE email = '$email'");

        // Fetch user details for personalization
        $user_query = $conn->query("SELECT firstname FROM login WHERE email = '$email'");
        $user = $user_query->fetch_assoc();
        $firstname = $user['firstname'];

        echo "<script>
            alert('Account verified successfully. Welcome, $firstname!');
            window.location.replace('login.php');
        </script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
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
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
        }
        input[type="text"] {
            width: 80%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <form action="verification.php" method="POST">
        <h2>OTP Verification</h2>
        <label for="otp_code">Crave and Bake by Nisa</label> <br> <br>
        <label for="otp_code">Enter OTP:</label>
        <input type="text" name="otp_code" id="otp_code" required placeholder="Enter OTP">
        <button type="submit" name="verify">Verify</button>
    </form>
</body>
</html>