<?php
session_start();

// Redirect to login page if session is not active
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

// Database connection
include('configrc.php');

// Fetch user details from the database using the email stored in the session
$email = $_SESSION['email'];
$query = "SELECT * FROM login WHERE email = '$email'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname = mysqli_real_escape_string($conn, $_POST['lastname']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);  // Get address input

    // Update the user profile in the database
    $updateQuery = "UPDATE login SET firstname = '$firstname', lastname = '$lastname', contact = '$contact', address = '$address' WHERE email = '$email'";

    if (mysqli_query($conn, $updateQuery)) {
        echo "<script>alert('Profile updated successfully'); window.location.href = 'HEADLINE.php';</script>";
    } else {
        echo "<script>alert('Error updating profile. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>

    <style>
        .form {
            background-color: pink;
            height: fit-content;
            margin-top: 100px;
            margin-left: 580px;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 450px;
            text-align: center;
        }
        body {
            font-family: Arial, sans-serif;
            height: 100vh;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
             background-image: url('../images/pink.jpg');
    background-size: cover; 
    background-position: center; 
    background-repeat: no-repeat; 
    height: 100vh; 
        }

        h2 {
            margin-bottom: 20px;
            font-size: 24px;
        }

      

        button {
            background-color: gray;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            width: 100%;
        }

        button:hover {
            background-color: #0056b3;
        }
        .title{
            font-size: 20px;
        }
       #t1, #t2{
        margin-right: 240px;
       }
       #t3
       {
        margin-right: 260px;
       }
       #t4{
        margin-right: 160px;
       }
       .input-field{
    font-size: 15px;
    background: rgba(255, 255, 255, 0.2);
    color: #000000;
    height: 50px;
    width: 80%;
    padding: 0 0px 0 45px;
    border: none;
    border-radius: 30px;
    outline: none;
    transition: .2s ease;
    font-size: 16px;
       }
    
   

 
    </style>
      <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

    <div class="form">
        <form action="edit_profile.php" method="POST">
            <h2>Edit Profile</h2>
            <i class="bx bx-user"></i>

            <label for="firstname" class="title" id="t1">First Name:</label>
            <input type="text" class="input-field" id="firstname" name="firstname" value="<?php echo htmlspecialchars($user['firstname']); ?>" required><br><br>
            <i class="bx bx-user"></i>

            <label for="lastname" class="title" id="t2">Last Name:</label>
            <input type="text" class="input-field"  id="lastname" name="lastname" value="<?php echo htmlspecialchars($user['lastname']); ?>" required><br><br>
            <i class="bx bx-phone"></i>

            <label for="contact" class="title" id="t3">Contact:</label>
            <input type="text" class="input-field"  id="contact" name="contact" value="<?php echo htmlspecialchars($user['contact']); ?>" required><br><br>
            <i class="bx bx-map"></i>

            <label for="address" class="title" id="t4">Address (Optional):</label>
            <input type="text" class="input-field"  id="address" name="address" value="<?php echo htmlspecialchars($user['address']); ?>"><br><br>
        
            
            <button type="submit">Update Profile</button>
        </form>
    
        <a href="HEADLINE.php"><button>Back to Profile</button></a>
    </div>
</body>
</html>
