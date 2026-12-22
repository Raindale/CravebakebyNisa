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

// pictures para sa headline
$images = [
    "images/slide1.png",
    "images/slide2.png",
    "images/slide3.png",
    "images/slide4.png"
];
$buttonLink = "bento.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crave and Bake</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="icon" href="images/LOGO.png">
    <link rel="stylesheet" href="css/headline.css">
</head>
<body>

<!-- Header & Dropdown Menu -->
<header class="header">
    <div class="logo">
        <img src="images/LOGO.png" alt="Logo">
    </div>
    <nav class="nav-links">
        <a href="HEADLINE.php" class="nav_button">Home</a>
        
        <!-- Dropdown Menu -->
        <div class="dropdown">
            <button class="burger-icon" onclick="toggleDropdownMenu()">Menu</button>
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

        <!-- User Info Menu -->
        <div class="body">
            <div class="menu-bar-1" id="menuBar1">
                <i class="fas fa-user"></i> <!-- Font Awesome user icon -->
            </div>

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
                    <p>No account found. Please login or register <a href="login.php">log in</a></p>
                <?php endif; ?>
            </div>
        </div>

        <script>
            const menuBar1 = document.getElementById('menuBar1');
            const toggleMenu1 = document.getElementById('toggleMenu1');

            menuBar1.addEventListener('click', () => {
                toggleMenu1.style.display = toggleMenu1.style.display === 'block' ? 'none' : 'block';
            });

            document.addEventListener('click', (event) => {
                if (!menuBar1.contains(event.target) && !toggleMenu1.contains(event.target)) {
                    toggleMenu1.style.display = 'none';
                }
            });
        </script>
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


<!-- Headline Java Effect -->
<div class="content">
    <div class="slider">
        <div class="slides">
            <?php foreach ($images as $index => $image): ?>
                <img src="<?php echo $image; ?>" alt="Slideshow Image">
            <?php endforeach; ?>
        </div>
        
        <!-- Buttons -->
        <div class="button-container" style="display: <?php echo (isset($images[0])) ? 'block' : 'none'; ?>">
            <a href="<?php echo $buttonLink; ?>">
                <button class="navigate-btn">Order Now</button>
            </a>
        </div>

        <!-- Navigation Dots -->
        <div class="dots">
            <?php for ($i = 0; $i < count($images); $i++): ?>
                <div class="dot" data-index="<?php echo $i; ?>"></div>
            <?php endfor; ?>
        </div>

        <!-- Navigation Arrows -->
        <button class="arrow arrow-left" onclick="showPreviousSlide()">&#10094;</button>
        <button class="arrow arrow-right" onclick="showNextSlide()">&#10095;</button>
    </div>
</div>

<!-- Headline Pictures Java Effect -->
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slides img');
    const totalSlides = slides.length;
    const dots = document.querySelectorAll('.dot');

    function showNextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % totalSlides;
        slides[currentSlide].classList.add('active');
        updateDots();
    }

    function showPreviousSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        slides[currentSlide].classList.add('active');
        updateDots();
    }

    function updateDots() {
        dots.forEach(dot => dot.classList.remove('active'));
        dots[currentSlide].classList.add('active');
    }

    slides[currentSlide].classList.add('active');
    setInterval(showNextSlide, 4000);
</script>

<!-- Catalog  -->
<div class="catalog">
    <h2>What are you looking for?</h2>
    <div class="catalog-items">
        <div class="catalog-item">
            <img src="images/bent.jpg" alt="Bento Series">
            <a href="bento.php" class="catalog-link">Bento Series</a>
        </div>
        <div class="catalog-item">
            <img src="images/cupcake-7.jpg" alt="Cupcakes">
            <a href="cupcake.php" class="catalog-link" id="cupcake">Cupcakes</a>
        </div>
        <div class="catalog-item">
            <img src="images/numm.jpg" alt="Number Cake">
            <a href="numbercake.php" class="catalog-link">Number Cake</a>
        </div>
        <div class="catalog-item">
            <img src="images/round12.jpg" alt="Round Cake">
            <a href="roundcake.php" class="catalog-link">Round Cake</a>
        </div>
        <div class="catalog-item">
            <img src="images/bolk.jpg" alt="Bulk Order">
            <a href="Bulkorders.php" class="catalog-link">Bulk Orders</a>
        </div>
    </div>
</div>

<!-- About Us -->
<div class="about-section">
    <div class="overlay">
        <p> Our bakery is a haven for cake lovers and sweet enthusiasts alike. From the delightful aroma that fills the air to the beautifully crafted creations that tempt your taste buds, each slice is a celebration. Every treat we bake is infused with passion and artistry, ensuring that every bite is not just dessert but a moment to savor. </p>
        <a href="about_us.php" class="btn">Learn More</a>
    </div>
</div>

<!-- Reviews -->
<div class="reviews">
    <h2>Customer Reviews</h2>
    <div class="reviews-img">
        <img src="images/rev1.jpg" alt="Review 1">
        <img src="images/rev8.jpg" alt="Review 2">
        <img src="images/rev7.jpg" alt="Review 3">
        <img src="images/rev3.jpg" alt="Review 4">
    </div>
</div>

<br><br><br><br>

<!-- Footer -->
<footer id="footer">
<div class="footer-header">
                <p>Connect with us on social media or reach us via phone or visit our physical store.</p>
            </div>
            <div class="footer-icons">
                <a href="https://www.facebook.com/NisaBakeshop" class="icon"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.instagram.com/customcakesbynisa/" class="icon"><i class="fab fa-instagram"></i></a>
                <a class="icon" title="+63 9355 150 9291"><i class="fas fa-phone-alt"></i></a>
                <a href="https://maps.app.goo.gl/deHMZ9dyqucWkZRJ9" class="icon" target="_blank"><i class="far fa-map"></i></a>
            </div>
    <p id="foot">&copy; 2024 Crave & Bake. All Rights Reserved.</p>
    <div class="footer-links">
        <a href="privacy-policy.php">Privacy Policy</a>
        <a href="terms-and-condition.php">Terms & Conditions</a>
        <a href="faqs.php">FAQs</a>
    </div>
</footer>

</body>
</html>