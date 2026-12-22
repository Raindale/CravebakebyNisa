<?php
session_start();
include('configrc.php'); // Include database connection

// If the cart is empty, redirect to the menu page
if (empty($_SESSION['cart'])) {
    header("Location: bento.php");
    exit;
}

// Check login status
$is_logged_in = isset($_SESSION['email']);
$user = [];

if ($is_logged_in) {
    $email = $_SESSION['email'];
    $query = "SELECT * FROM login WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
    
    // Check if required fields are missing
    if (empty($user['firstname']) || empty($user['lastname']) || empty($user['email']) || empty($user['address'])) {
        echo "<script>alert('All required fields (Firstname, Lastname, Email, Address) must be filled out. Please update your profile.');</script>";
        echo "<script>window.location.href = 'edit_profile.php';</script>";
        exit;
    }
}

// Handle item deletion
if (isset($_POST['delete_item'])) {
    $itemKey = $_POST['delete_item'];

    // Remove the item from the cart
    if (isset($_SESSION['cart'][$itemKey])) {
        unset($_SESSION['cart'][$itemKey]);
    }

    // Re-index the cart array to prevent gaps in the array
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

// Handle quantity updates via AJAX
if (isset($_POST['update_quantity'])) {
    $itemKey = $_POST['item_key'];
    $newQuantity = $_POST['quantity'];

    if (isset($_SESSION['cart'][$itemKey])) {
        // Update the quantity in the session
        $_SESSION['cart'][$itemKey]['quantity'] = $newQuantity;
    }

    // Recalculate the subtotal
    $subtotal = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total = (float)$item['price'] * (int)$item['quantity'];
        $subtotal += $total;
    }

    // Return the updated subtotal as a JSON response
    echo json_encode(['subtotal' => number_format($subtotal, 2)]);
    exit;
}

// Calculate the subtotal
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $total = (float)$item['price'] * (int)$item['quantity'];
    $subtotal += $total;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Add your existing styling here */
        .cart-container { width: 80%; margin: 50px auto; padding: 20px; background-color:rgb(255, 220, 225); border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); }
        .cart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .cart-header h2 { margin: 0; }
        .cart-table { width: 100%; border-collapse: collapse; }
        .cart-table th, .cart-table td { padding: 10px; text-align: center; }
        .cart-table img { width: 50px; height: 50px; object-fit: cover; }
        .cart-table th { background-color:  rgb(255, 220, 225); }
        .cart-table td { background-color: rgb(255, 220, 225); }
        .cart-footer { display: flex; justify-content: space-between; align-items: center; font-weight: bold; margin-top: 20px; margin-left: 1100px; }
        .cart-footer .total { font-size: 1.2em; }
        .cart-actions { text-align: right; }
        .cart-actions button { padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .cart-actions button:hover { background-color: #218838; }
        .quantity-buttons { display: flex; align-items: center; }
        .quantity-buttons button { padding: 5px 10px; margin: 0 5px; cursor: pointer; }
        .delete-btn {
            padding: 5px 10px;
            background-color: red;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete-btn:hover {
            background-color: darkred;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0, 0, 0);
            background-color: rgba(0, 0, 0, 0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
        #order {
            text-decoration: none;
            color: black;
        }
        .edit {
            color: black;
            text-decoration: none;
            border-radius: 5px;
            padding: 3px;
        }
        .qr {
            margin-left: 490px;
        }
    </style>
</head>
<body>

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

<form action="payment.php" method="post">  
    <div class="cart-container">
        <?php if ($is_logged_in): ?>
            <div class="user-details">
                <h2>User Details</h2>
                <br>
                <p><strong>Firstname:</strong> <?= htmlspecialchars($user['firstname']) ?></p>
                <p><strong>Lastname:</strong> <?= htmlspecialchars($user['lastname']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                <p><strong>Contact:</strong> <?= htmlspecialchars($user['contact']) ?></p>
                <p><strong>Complete Address:</strong> <?= htmlspecialchars($user['address']) ?></p>
            </div>
            
            <a href="edit_profile.php" id="edit"> <button class="edit"><i class="fas fa-pencil-alt"></i> Edit Profile</button></a>
        <?php endif; ?>
        <br><br>

        <div class="cart-header">
            <h2>Payment Gcash: 09551509291</h2>
        </div>
        <div class="qr">
            <img src="qrcode.jpg" alt="" height="250px">
        </div>

        <div class="ref">
            <label for="ref">Reference Number: </label>
            <input type="text" name="reference_number" required>
        </div>

        <div class="cart-footer">
            <div class="total">Subtotal: <span id="subtotal">₱<?= number_format($subtotal, 2) ?></span></div>
        </div>

        <div class="cart-actions">
            <button id="checkoutBtn" type="submit" name="checkoutBtn">Confirm Payment</button>
        </div>
    </div>
</form>

<?php
if (isset($_POST['checkoutBtn'])) {
    $reference_number = $_POST['reference_number'];
    $payment_method = 'gcash';
    $user_id = $user['id']; // Assuming `id` is the primary key in the `login` table

    foreach ($_SESSION['cart'] as $item) {
        $menu_name = $item['name'];
        $price = (float)$item['price'];
        $quantity = (int)$item['quantity'];
        $total = $price * $quantity;

        // Update the order in the database with the reference number
        $query = "UPDATE order_summary SET
            reference_number = '$reference_number',
            payment_method = '$payment_method',
            status = 'paid'
            WHERE user_id = '$user_id'";

        if (!mysqli_query($conn, $query)) {
            die("Error: " . mysqli_error($conn));
        }
    }

    // Clear the cart after successful checkout
    unset($_SESSION['cart']);
    echo "<script>alert('Payment successfully!');</script>";
    echo "<script>window.location.href = 'summary.php';</script>";
    exit;
}
?>

</body>
</html>
