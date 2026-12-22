
<?php
session_start();
include('configrc.php');

if (!isset($_SESSION['verified']) || !$_SESSION['verified']) {
    echo "<script>alert('Unauthorized access!'); window.location.replace('login.php');</script>";
    exit;
}

if (isset($_POST['reset_password'])) {
    $email = $_SESSION['mail'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

    $conn->query("UPDATE login SET password = '$new_password' WHERE email = '$email'");

    echo "<script>alert('Password reset successful!'); window.location.replace('login.php');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set New Password</title>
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
        }

        h2 {
            margin-bottom: 20px;
            font-size: 24px;
        }

        input[type="password"], input[type="text"] {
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

        #new_password {
            margin-top: 10px;
            width: 250px;
        }

        .toggle-password {
            cursor: pointer;
            font-size: 18px;
            margin-top: 5px;
            position: absolute;
            right: 40px;
            top: 117px; /* adjust position based on form */
        }

        .form-container {
            position: relative;
        }
    </style>
</head>
<body>
    <form action="set_new_password.php" method="POST" class="form-container">
        <h2>Set New Password</h2>
        <label for="new_password">Enter New Password:</label>
        <input type="password" name="new_password" required id="new_password" minlength="8" maxlength="25">
        <span class="toggle-password" id="togglePassword">👁️</span>
        <br>
        <button type="submit" name="reset_password">Reset Password</button>
    </form>

    <script>
        const togglePasswordButton = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('new_password');

        togglePasswordButton.addEventListener('click', function () {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                togglePasswordButton.textContent = '👁️‍🗨️';  // Update to "Hide" icon
            } else {
                passwordInput.type = 'password';
                togglePasswordButton.textContent = '👁️';  // Update to "Show" icon
            }
        });
    </script>
</body>
</html>
