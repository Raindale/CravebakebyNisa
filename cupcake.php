<?php

//User Account Details yan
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
// Prevent adding to cart if not logged in
if (isset($_POST['add_to_cart'])) {
    if (!$is_logged_in) {
        echo "<script>alert('You need to log in to add items to the cart.'); window.location.href='login.php';</script>";
        exit;
    }
}

?>
<?php 
// Add item to cart
if (isset($_POST['add_to_cart'])) {
    if (!$is_logged_in) {
        // Redirect to login page or show an alert
        echo "<script>alert('Please log in to see items to your cart.'); window.location.href = 'login.php';</script>";
        exit;
    }
}
?>
<?php 
// Add item to cart
if (isset($_POST['add_to_cart'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $quantity = $_POST['quantity'];

    // Check if the item already exists in the cart
    $exists = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['name'] == $name) {
            $item['quantity'] += $quantity; // Update quantity
            $exists = true;
            break;
        }
    }

    // If the item doesn't exist, add it to the cart
    if (!$exists) {
        $_SESSION['cart'][] = [
            'name' => $name,
            'price' => $price,
            'image' => $image,
            'quantity' => $quantity,
        ];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>

    <!-- CSS -->
    <link rel="stylesheet" href="styles.css">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body>

<!-- Header & Dropdown Menu -->
<header class="header">
    <div class="logo">
        <img src="LOGO.png" alt="Logo">
    </div>
    <nav class="nav-links">
        <a href="HEADLINE.php" class="nav_button">Home</a>
        <div class="dropdown">
            <button class="burger-icon" onclick="toggleMenu()">Menu</button>
            <!--<div class="dropdown-content">
                <a href="bento.php">Bento Series</a>
                <a href="cupcake.php">Cupcakes</a>
                <a href="numbercake.php">Number Cake</a>
                <a href="roundcake.php">Round Cake</a>
                <a href="Bulkorders.php">Bulk Orders</a>
            </div>-->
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
    
     <!-- Navbutton 1st -->
<div class="nav-wrapper">
    <button class="navbutton-icon" onclick="toggleNavMenu()">☰</button>

    <!-- User Icon Section -->
    <div class="user-nav">
        <div class="user-icon" id="userIcon">
            <i class="fas fa-user"></i> <!-- Font Awesome user icon -->
        </div>

        <div class="user-menu" id="userMenu">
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
                <p>No account found. Please login or register <a href="login.php">log in</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    const userIcon = document.getElementById('userIcon');
    const userMenu = document.getElementById('userMenu');

    userIcon.addEventListener('click', () => {
        userMenu.style.display = userMenu.style.display === 'block' ? 'none' : 'block';
    });

    document.addEventListener('click', (event) => {
        if (!userIcon.contains(event.target) && !userMenu.contains(event.target)) {
            userMenu.style.display = 'none';
        }
    });

    function toggleNavMenu() {
        const sideNav = document.getElementById('sideNav');
        sideNav.classList.toggle('active');
    }
</script>

<!-- Side Navigation Menu -->
<div class="side-nav" id="sideNav">
    <a href="HEADLINE.php">Home</a>
    <div class="side-menu">
        <button class="side-menu-btn" onclick="toggleDropdownMenu()"> Menu</button>
        <div class="side-menu-dropdown">
            <a href="bento.php">Bento Series</a>
            <a href="cupcake.php">Cupcakes</a>
            <a href="numbercake.php">Number Cake</a>
            <a href="roundcake.php">Round Cake</a>
            <a href="Bulkorders.php">Bulk Orders</a>
        </div>
    </div>
    <a href="about_us.php">About Us</a>
    <a href="cart.php">Cart</a>
    <a href="privacy-policy.php">Privacy and Policy</a>
    <a href="terms-and-condition.php">Terms & Condition</a>
    <a href="faqs.php">FAQS</a>
</div>
    
</header>

<!-- JavaScript for Navigation Button/Burger -->
<script>
document.querySelector('.burger-icon').addEventListener('click', function() {
    const navLinks = document.querySelector('.nav-links');
    navLinks.classList.toggle('active'); // Toggle the visibility of the nav links
});

    document.querySelector('.dropdown').addEventListener('click', function() {
    this.classList.toggle('active');
});

function toggleDropdownMenu() {
    const dropdown = document.querySelector('.side-menu-dropdown');
    dropdown.style.display = (dropdown.style.display === 'block') ? 'none' : 'block';
}

document.addEventListener('click', (event) => {
    const sideNav = document.getElementById('sideNav');
    const dropdown = document.querySelector('.side-menu-dropdown');
    if (!sideNav.contains(event.target) && dropdown.style.display === 'block') {
        dropdown.style.display = 'none';
    }
});
</script>

<script>
    /* Dropdown Java Effect */
    function toggleMenu() {
        const dropdown = document.querySelector('.dropdown');
        dropdown.classList.toggle('active');
    }
</script>

<!-- Font Awesome CSS 
<nav class="navbar navbar-expand-lg navbar-dark bg-dark" id="navbar-header">
    <a class="navbar-brand ml-3" href="#">Crave and Bake by Nisa</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <a class="nav-link ml-auto" href="./admin.php" style="color: rgb(255, 255, 255);">Admin Area</a>
    </div>
</nav> -->

<nav id="navbar1">
    <a href="bento.php">Bento Cake</a>
    <a href="cupcake.php">Cupcake</a>
    <a href="numbercake.php">Number Cake</a>
    <a href="roundcake.php">Round Cake</a>
    <a href="Bulkorders.php">Bulk Orders</a>
    </nav>

<div class="main">
    <section id="foodMenu">
            <div class="menus d-flex flex-wrap justify-content-center">
                <?php 
                    include('conn/conn.php');
                    $stmt = $conn->prepare("SELECT * FROM `cupcake` WHERE id >= 'CC001'");
                    $stmt->execute();
                    $result = $stmt->fetchAll();

                    foreach($result as $row) {
                        $image = $row['image'];
                        $menuName = $row['menu_name'];
                        $price = $row['price'];
                        $description = $row['description'];
                ?>

                <div class="card m-3" style="width: 15rem; background-color:rgba(0,0,0,0.5);">
                    <img src="images/<?= $image ?>" class="card-img-top" alt="<?= $menuName ?>" style="height:150px;">
                    <div class="card-body">
                        <h5 class="card-title"><?= $menuName ?></h5>
                        <p class="card-price" style="font-weight: bold; color: #3d3b3a;">Price: ₱<?= number_format($price, 2) ?></p>
                        <p class="card-text"><?= $description ?></p>
                    </div>
                    <div class="card-footer text-center">
                        <button class="add-to-cart-btn" data-name="<?= $menuName ?>" data-price="<?= $price ?>">Add to Cart</button>
                    </div>
                </div>

                <?php } ?>

            </div>
        </div>
    </section>
</div>

<!-- Add to Cart Modal -->
<div id="addToCartModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2>Add to Cart</h2>
        <form id="addToCartForm">
            <label for="cakeFlavor">Choose a flavor:</label>
    <select id="cakeFlavor" name="cakeFlavor" required>
        <option value="choco">Chocolate Moist</option>
        <option value="carrot">Carrot Cake</option>
        <option value="redvelvet">Red Velvet</option>
        <option value="vanilla">Vanilla Moist</option>
        <option value="ubemoist">Ube Moist</option>
    </select>
    <label for="package">Add-ons:</label>
    <select id="package" name="package" required>
        <option value="cupcake">1 Dozen Cupcakes</option>
    </select>
            <label for="message">Message to Seller:</label>
            <input type="text" id="message">
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" min="1" value="1" required>
            <p>Total Price: <span id="totalPrice">0</span></p>
            <button type="submit" class="submit-btn">Add to Cart</button>
        </form>
    </div>
</div>

<br><br><br>

<!-- Footer -->
<footer id="footer">
    <p id="foot">&copy; 2024 Crave & Bake. All Rights Reserved.</p>
    <div class="footer-links">
        <a href="privacy-policy.php">Privacy Policy</a> 
        <a href="terms-and-condition.php">Terms & Conditions</a> 
        <a href="faqs.php">FAQs</a>
    </div>
</footer>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
    button.addEventListener('click', function () {
        const name = this.getAttribute('data-name');
        const price = this.getAttribute('data-price');
        const image = this.closest('.card').querySelector('img').getAttribute('src');
        const quantity = 1; // Default quantity (you can modify this to allow quantity input)

        // Create a hidden form and submit it to the server
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'cupcake.php'; // You can change this to your appropriate page for handling cart addition

        // Append hidden inputs to the form
        form.appendChild(createInput('name', name));
        form.appendChild(createInput('price', price));
        form.appendChild(createInput('image', image)); 
        form.appendChild(createInput('quantity', quantity));
        form.appendChild(createInput('add_to_cart', '1')); // Add the identifier to trigger adding to cart

        // Submit the form
        document.body.appendChild(form);
        form.submit();

        // Alert the user that the item has been added to the cart
        alert(`${name} has been added to your cart!`);
    });
});

// Helper function to create hidden inputs
function createInput(name, value) {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = name;
    input.value = value;
    return input;
}

</script>

</body>
</html>
