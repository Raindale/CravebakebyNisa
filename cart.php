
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
        .cart-table th { background-color:  rgb(255, 220, 225);}
        .cart-table td { background-color: rgb(255, 220, 225);; }
        .cart-footer { display: flex; justify-content: space-between; align-items: center; font-weight: bold; margin-top: 20px; }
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
        #order{
            text-decoration: none;
            color: black;
        }
        .edit{
           
            color: black;
            text-decoration: none;
            border-radius: 5px;
            padding: 3px;
            
        }
    </style>
</head>
<body>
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
                    <a href="summary.php"> <i class="fas fa-shopping-cart"></i>  Order Summary</a>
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
    
<div class="cart-container">
    <?php if ($is_logged_in): ?>
        <div class="user-details">
            <h2>User Details</h2>
            <br>
            <p><strong>Firstname:</strong> <?= htmlspecialchars($user['firstname']) ?></p>
            <p><strong>Lastname:</strong> <?= htmlspecialchars($user['lastname']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <p><strong>Contact:</strong> <?= htmlspecialchars($user['contact']) ?></p>
            <p><strong> Complete Address:</strong> <?= htmlspecialchars($user['address']) ?></p>
        </div>
        
        <a href="edit_profile.php" id="edit"> <button class="edit"><i class="fas fa-pencil-alt"></i> Edit Profile</button></a>

    <?php endif; ?>
    <br> <br>

    <div class="cart-header">
        <h2>Your Cart</h2>
        <a href="bento.php" id="order">Order Menu</a>
    </div>

    <table class="cart-table">
        <thead>
            <tr>
                <th>Menu Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($_SESSION['cart'] as $key => $item): 
                $price = (float)$item['price'];
                $quantity = (int)$item['quantity'];
                $total = $price * $quantity;
                ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td>₱<?= number_format($price, 2) ?></td>
                    <td>
                        <input type="number" class="quantity" data-item-key="<?= $key ?>" value="<?= $quantity ?>" min="1" style="width: 40px; text-align: center;" />
                    </td>
                    <td class="item-total" data-item-key="<?= $key ?>">₱<?= number_format($total, 2) ?></td>
                    <td>
                        <form action="cart.php" method="post" style="display:inline;">
                            <input type="hidden" name="delete_item" value="<?= $key ?>" />
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="cart-footer">
        <div class="total">Subtotal: <span id="subtotal">₱<?= number_format($subtotal, 2) ?></span></div>
    </div>

    <div class="cart-actions">
        <button id="checkoutBtn">Proceed to Checkout</button>
    </div>
</div>

<!-- Payment Method Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">Select Payment Method</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form method="post" action="cart.php">
    <input type="hidden" name="confirm_checkout" value="1">
    <select name="payment_method" required>
        <option value="" disabled selected>Choose Payment Method</option>
        <option value="gcash">GCash</option>
        <option value="cod">Cash on Delivery</option>
    </select>
    <button type="submit" class="btn btn-primary" id="confirmPayment">Confirm Checkout</button>
</form>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script>
    // Open payment modal when checkout button is clicked
    document.getElementById('checkoutBtn').addEventListener('click', function () {
        const paymentModal = new bootstrap.Modal(document.getElementById('paymentModal'));
        paymentModal.show();
    });

    // Handle payment confirmation
    document.getElementById('confirmPayment').addEventListener('click', function () {
        const paymentMethod = document.getElementById('paymentMethod').value;
        const totalAmount = <?= $subtotal ?>;
        const gcashNumber = '09551509291';

        /*if (paymentMethod === 'gcash') {
            // Redirect to GCash payment page
            window.location.href = "payment.php";
        } else if (paymentMethod === 'cod') {
            // For COD, redirect to payment page with a note
            alert(`For COD, please pay 50% upfront via GCash to ${gcashNumber}. Amount: ₱${(totalAmount * 0.5).toFixed(2)}`);
            window.location.href = "payment1.php";
        } else {
            alert("Please select a payment method.");
        }*/
    });

   
    // AJAX to update quantity and recalculate the subtotal
    $(document).on('change', '.quantity', function() {
        var itemKey = $(this).data('item-key');
        var quantity = $(this).val();

        $.ajax({
            url: 'cart.php',
            type: 'POST',
            data: {
                update_quantity: true,
                item_key: itemKey,
                quantity: quantity
            },
            success: function(response) {
                var data = JSON.parse(response);
                $('#subtotal').text('₱' + data.subtotal);
            }
        });
    });

    
</script>
<?php
// Handle checkout process
if (isset($_POST['confirm_checkout'])) {
    $payment_method = $_POST['payment_method'];
    $user_id = $user['id']; // Assuming `id` is the primary key in the `login` table
    $firstname = $user['firstname'];
    $lastname = $user['lastname'];
    $email = $user['email'];
    $contact = $user['contact'];
    $address = $user['address'];
    $subtotal = 0;

    foreach ($_SESSION['cart'] as $item) {
        $menu_name = $item['name'];
        $price = (float)$item['price'];
        $quantity = (int)$item['quantity'];
        $total = $price * $quantity;
        $subtotal += $total;

        // Generate a unique order ID for this checkout session
        $order_id = uniqid();

        // Insert order into the database
        $query = "INSERT INTO order_summary (
            user_id, firstname, lastname, email, contact, address,
            order_id, menu_name, price, quantity, total, subtotal,
            payment_method, status
        ) VALUES (
            '$user_id', '$firstname', '$lastname', '$email', '$contact', '$address',
            '$order_id', '$menu_name', '$price', '$quantity', '$total', '$subtotal',
            '$payment_method', 'pending'
        )";

        if (!mysqli_query($conn, $query)) {
            die("Error: " . mysqli_error($conn));
        }
    }

    // Clear the cart after successful checkout
    
    echo "<script>alert('Order placed successfully!');</script>";
    echo "<script>window.location.href = 'payment.php';</script>";
    exit;
}
?>

</body>
</html>
