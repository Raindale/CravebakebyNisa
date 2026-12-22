
<?php

//User Account Details yan
session_start();

// Check login status
$is_logged_in = isset($_SESSION['email']);

// If logged in, fetch user details
if ($is_logged_in) {
    include('configrc.php');

    $email = $_SESSION['email'];
    $query = "SELECT * FROM login WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
}


?>




<?php

include('configrc.php'); // Include database connection

// Check login status
$is_logged_in = isset($_SESSION['email']);
$user = [];

if ($is_logged_in) {
    $email = $_SESSION['email'];
    $query = "SELECT * FROM login WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
    
    if (!$user) {
        echo "<script>alert('No user found.');</script>";
        echo "<script>window.location.href = 'login.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('Please login to view your order summary.');</script>";
    echo "<script>window.location.href = 'login.php';</script>";
    exit;
}

// Fetch the orders for the logged-in user
$email = $user['email'];
$query = "SELECT * FROM order_summary WHERE email = '$email'";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Error retrieving orders: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Summary</title>
    <link rel="stylesheet" href="css/headline.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* styles.css */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

.summary-container {
    width: 80%;
    margin: 50px auto;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

.summary-container h2 {
    text-align: center;
    color: #333;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th, table td {
    padding: 10px;
    text-align: center;
    border: 1px solid #ddd;
}

table th {
    background-color: #f2f2f2;
    color: #333;
}

table td {
    background-color: #fff;
    color: #666;
}

table tr:nth-child(even) {
    background-color: #f9f9f9;
}

table tr:hover {
    background-color: #f1f1f1;
}

a {
    color: #333;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
    color: #007bff;
}

a#backToMenu {
    display: block;
    text-align: center;
    margin-top: 20px;
    padding: 10px 20px;
    background-color: #28a745;
    color: #fff;
    border-radius: 5px;
    width: fit-content;
    margin: 0 auto;
}

a#backToMenu:hover {
    background-color: #218838;
}

    </style>
</head>
<body>
    <!-- Header & Dropdown Menu -->
<header class="header">
    <div class="logo">
        <img src="images/LOGO.png" alt="Logo">
    </div>
    <nav class="nav-links">
        <a href="HEADLINE.php" class="nav_button">Home</a>
        <div class="dropdown">
            <button class="burger-icon" onclick="toggleMenu()">Menu</button>
            <div class="dropdown-content">
                <a href="bento.php">Bento Series</a>
                <a href="cupcake.php">Cupcakes</a>
                <a href="numbercake.php">Number Cake</a>
                <a href="roundcake.php">Round Cake</a>
                <a href="Bulkorders.php">Bulk Orders</a>
            </div>
        </div>
        <a href="about_us.php">About Us</a>
        <a href="cart.php" class="fas fa-shopping-cart" id="icons"></a>
        <div class="body">
            <div class="menu-bar-1" id="menuBar1">
                <i class="fas fa-user"></i> <!-- Font Awesome user icon -->
            </div>

            <!-- Toggle menu -->
            <div class="toggle-menu-1" id="toggleMenu1">
                <?php if ($is_logged_in): ?>
                    <p><strong>Username: <?php echo htmlspecialchars($user['firstname']) . " " . htmlspecialchars($user['lastname']); ?></strong></p>
                    <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
                    <p>Contact: <?php echo htmlspecialchars($user['contact']); ?></p>
                    <?php if (!empty($user['address'])): ?>
                        <p>Address: <?php echo htmlspecialchars($user['address']); ?></p>
                    <?php endif; ?>
                    <a href="edit_profile.php"><i class="fas fa-pencil-alt"></i> Edit Profile</a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                    <p>No account found. Please login or register<a href="login.php">log in</a></p>
                <?php endif; ?>
            </div>
        </div>

        <script>
            // JavaScript for toggling the menu
            const menuBar1 = document.getElementById('menuBar1');
            const toggleMenu1 = document.getElementById('toggleMenu1');

            menuBar1.addEventListener('click', () => {
                toggleMenu1.style.display = toggleMenu1.style.display === 'block' ? 'none' : 'block';
            });

            // Close the menu when clicking outside of it
            document.addEventListener('click', (event) => {
                if (!menuBar1.contains(event.target) && !toggleMenu1.contains(event.target)) {
                    toggleMenu1.style.display = 'none';
                }
            });
        </script>
        <!--HANGGANG DITO-->

    </nav>
</header>

<script>
    /* Dropdown Java Effect */
    function toggleMenu() {
        const dropdown = document.querySelector('.dropdown');
        dropdown.classList.toggle('active');
    }
</script>
    
    <div class="summary-container">
        <h2>Order Summary</h2>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Menu Name</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Payment Method</th>
                        <th>Status</th>
                        <th>Reference Number</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($order['id']) ?></td>
                            <td><?= htmlspecialchars($order['menu_name']) ?></td>
                            <td><?= $order['quantity'] ?></td>
                            <td>₱<?= number_format($order['total'], 2) ?></td>
                            <td><?= htmlspecialchars($order['payment_method']) ?></td>
                            <td><?= htmlspecialchars($order['status']) ?></td>
                            <td><?= htmlspecialchars($order['reference_number']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No orders found for this user.</p>
        <?php endif; ?>
    </div>

  
</body>
</html>
