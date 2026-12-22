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

    <style>
        

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;300;400;500;600&display=swap');

html{
    scroll-behavior: smooth;
    overflow-x: hidden;
}
body {
    background-image: url('images/about-us-bg.PNG');
    padding: 0;
    margin: 0;
    font-family: 'poppins', sans-serif;
    background-color: #FFFFFF;
    color: #333;
}

/* Header */
.header {
    position: relative;
    top: 0;
    width: 100%;
    background-color: #91DDCF;
    color: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 10px;
    z-index: 1000;
}

.logo {
    display: flex;
    align-items: center;
    margin-left: 20px;
}

.logo img {
    height: 65px;
    margin-right: 10px;
    border-radius: 50%;
    object-fit: cover;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 25px;
    padding-right: 20px;
}

.nav-links a {
    color: white;
    text-decoration: none;
    font-size: 1.2em;
}

.nav-links a:hover {
    color: #007B7F;
}
.nav_button {
    font-size: 18;
    margin-right: -5px;
}

@media screen and (max-width: 768px) {
    .nav-links {
        display: none;
        flex-direction: column;
    }

    .nav-links.active {
        display: flex;
    }

    .burger-icon {
        display: block;
    }

    .nav-button {
        display: none;
    }
}

/* Dropdown Menu */
.dropdown {
    position: relative;
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: #fff;
    color: transparent;
    min-width: 150px;
    padding: 15px;
    z-index: 1;
    border-radius: 8px;
    left: 50%;
    transform: translateX(-50%);
}

.dropdown-content a {
    color: #333;
    padding: 8px 0;
    display: block;
    text-decoration: none;
    font-size: 0.9em;
    transition: none;
}

.dropdown-content a:hover {
    color: #F67280;
}

/* Show dropdown on active */
.dropdown.active .dropdown-content {
    display: flex;
    flex-direction: column;
}

.burger-icon {
    font-size: 1.3em;
    cursor: pointer;
    background-color: #91DDCF;
    border: none;
    color: white;
    transition: background-color 0.3s, color 0.3s;
}

.burger-icon:hover {
    background-color: #91DDCF;
    color: #005F5F;
}

/* Navigation Button 1st */
.nav-wrapper{
    display: none;
}

@media screen and (max-width: 768px) {
    .nav-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
}

/* Navigation Button*/
.navbutton-icon {
    background-color: transparent;
    border: none;
    font-size: 29px;
    color: #fff;
    cursor: pointer;
    padding-right: 20px;
    padding-bottom: 5px;
}


.user-nav {
    display: display;
    align-items: center;
}

.user-icon {
    font-size: 23px;
    color: #fff;
    margin-right: 15px;
    cursor: pointer;
    padding-right: 10px;
}

.user-menu {
    display: none; /* Hidden by default */
    position: absolute;
    top: 50px;
    right: 10px;
    background-color: #484848e1;
    color: #dfdfdf;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    border-radius: 5px;
    width: 300px;
    height: 750%; /* 1/4th of the viewport height */
    padding: 10px;
}

.user-menu a {
    color: white;
    text-decoration: none;
    display: block;
    padding-left: 2px;
    padding-top: 25px;
}

.user-menu a:hover {
    color: rgb(206, 95, 114);
}


/* Side Navigation Menu */
.side-nav {
    position: fixed;
    left: -250px;
    top: 0;
    height: 100%;
    width: 250px;
    background-color: #f798a2 !important;
    transition: 0.3s ease;
    z-index: 1000;
    padding-top: 60px;
}

.side-nav a {
    padding: 8px 16px;
    text-decoration: none;
    font-size: 18px;
    color: white;
    display: block;
    transition: 0.3s;
}

.side-nav a:hover {
    background-color: pink;
}

.side-nav.active {
    right: 0;
}

.side-dropdown {
    padding: 10px;
}

/* Menu Button */
.side-menu-btn {
    background-color: #f798a2;
    border: none;
    color: white;
    padding: 8px;
    font-size: 19px;
    cursor: pointer;
    width: 100%;
    text-align: left;
    padding-left: 15px;
}

.side-menu-btn:hover {
    background-color: pink;
}

.side-menu-dropdown {
    display: none;
    background-color: #f798a2;
    padding-left: 20px;
    position: relative;
}

.side-menu-dropdown a {
    color: white;
    text-decoration: none;
    padding: 8px;
    display: block;
}

.side-menu-dropdown a:hover {
    background-color: rgb(226, 121, 139);
}

@media screen and (max-width: 768px) {
    .side-nav {
        right: -250px;
    }

    .side-nav.active {
        right: 0;
    }
}

@media screen and (max-width: 768px) {
    .navbutton-icon {
        font-size: 24px;
        padding-right: 15px;
    }

    .user-icon {
        font-size: 20px;
    }

    .side-nav.active {
        left: 0;
    }
}

/* Main Section */
.about-us {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }

        .about-us h2 {
            font-size: 45px;
            color: #d64b4b;
            text-align: center;
            margin-bottom: 30px;
        }

        .section {
            margin-bottom: 30px;
        }

        .section h3 {
            font-size: 20px;
            color: #d64b4b;
            margin-bottom: 25px;
        }

        .section p {
            margin-bottom: 25px;
            line-height: 1.7;
        }

        .section ul {
            list-style-type: disc;
            padding-left: 20px;
        }

        .section li {
            margin-bottom: 10px;
        }

/* Footer */
#footer {
    background-color: #74c7b8;
    color: white;
    padding: 25px 0;
    width: 100%;
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
}

#footer p {
    font-size: 17px;
    margin: 0;
}

.footer-links {
    margin-top: 10px;
    margin-bottom: -10px;
}

.footer-links a {
    color: white;
    text-decoration: none;
    font-size: 12px;
    margin: 0 5px;
}

.footer-links a:hover {
    text-decoration: underline;
    color: #007B7F;
}

.footer-header p {
    font-size: 12px;
    font-style: normal;
}

.footer-icons {
    display: flex;
    justify-content: center;
}

.footer-icons i:hover {
    color:#007B7F;
}

.footer-icons .icon {
    color: #fff;
    font-size: 25px;
    margin: 0 10px;
    text-decoration: none;
    padding: 7px;
    align-items: center;
    justify-content: center;
    width: 20px;
    height: 20px;
    margin-bottom: 20px;
}
/*user account css*/  
.body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        margin-right: 15px;
        display: flex;
        justify-content: center;
        align-items: center;
        background-color: #91DDCF;
    }

    /* Menu bar styles */
    .menu-bar-1 {
        top: 10px;
        right: 10px;
        cursor: pointer;
        color: #fff;
        padding: 10px 15px;
        border-radius: 5px;
        font-size: 24px;
    }

    /* Toggle menu styles */
    .toggle-menu-1 {
        display: none; /* Hidden by default */
        position: absolute;
        top: 50px;
        right: 10px;
        background-color: #484848e1;
        color: #dfdfdf;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        border-radius: 5px;
        width: 300px;
        height: 750%; /* 1/4th of the viewport height */
        padding: 10px;
        
    }

    .toggle-menu-1 a {
        text-decoration: none;
        color: #e0e0e0;
        display: block;
        padding: 10px;
        border-bottom: 1px solid #f0f0f0;
       
    }

    .toggle-menu-1 a:last-child {
        border-bottom: none;
    }

    .toggle-menu-1 a:hover {
        background-color: #b3b0b0;
    }
    .content {
        position: relative;
        z-index: 1;
    }
    

@media screen and (max-width: 768px) {
    .menu-bar-1 {
        font-size: 18px;
        margin-right: 10px;
        padding-right: 5px;
    }

    .toggle-menu-1 {
        width: 150px;
        top: 50px;
        left: auto;
        right: 10px;
        padding: 10px;
    }

    .toggle-menu-1 a {
        font-size: 14px;
        padding-top: 15px;
    }
}

@media screen and (max-width: 480px) {
    .menu-bar-1 {
        font-size: 16px;
        padding-right: 3px;
    }

    .toggle-menu-1 {
        width: 120px;
        padding: 8px;
    }

    .toggle-menu-1 a {
        font-size: 12px;
        padding-top: 10px;
    }
}
    
/* Responsive Design */
@media (max-width: 768px) {
    .about-section {
        height: auto;
    }

}

@media (max-width: 480px) {
    .header {
        padding: 10px;
    }

    .logo img {
        height: 40px;
    }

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

<!-- About Us -->
<main>
    <section class="about-section">
    <div class="about-us">
    <h2>About Us</h2>
    
    <div class="section">
        <center><h3>FROM A HUMBLE DREAM TO A BAKING STUDIO</h3></center>
        <p>Crave and Bake was born in January 2023, from a small dream and a modest budget of PHP 2,500. Inspired by the artistry of bento cakes on social media, we transformed our passion for design and baking into a business, creating delightful treats from a small baking space in Antipolo City. With hard work, faith, and the unwavering support of our customers, Crave and Bake has grown into a vibrant baking studio, dedicated to crafting sweets that make every celebration memorable.</p>
    </div>
    
    <div class="section">
        <center><h3>OUR GROWTH AND COMMITMENT TO QUALITY</h3></center>
        <p>What started with basic equipment has evolved with investments in professional tools and a studio space, allowing us to expand our offerings and refine our craft. By March 2023, we had moved into a renovated baking studio, providing a cozy space for creating a variety of treats. With each cupcake, cake, and cakesicle, we focus on delivering a taste of homemade goodness combined with elegant, custom designs to add sweetness to your special moments.</p>
    </div>

    <div class="section">
       <center><h3>OUR PURPOSE</h3></center>
        <p>Crave and Bake was founded to bring joy and creativity into every cake we make. We focus on two core offerings:</p>       
        <p><strong>Custom Cakes for Every Occasion:</strong> Whether it's a birthday, wedding, or any celebration, each cake is handcrafted with love and care, using fresh ingredients to ensure quality in every bite.</p>  
        <p><strong>A Touch of Artistry in Every Treat:</strong> From bento cakes to number cakes, we offer a personalized experience, collaborating with you to bring your unique cake ideas to life. Our cakes are not just desserts—they’re memories in the making. </p>        
    </div>

    <div class="section">
        <center><h3>OUR VISION</h3></center>
        <center><p><strong><em>"Creating Sweet Moments for Every Occasion."</em></strong></p></center>
        <p>Our vision is to be the preferred bakery for those seeking both quality and creativity in their celebrations. We aspire to build a community of cake lovers and enthusiasts, providing a warm and welcoming space that celebrates both taste and art, one sweet moment at a time.</p>
    </div>
    </div>
        </section>
        <br>
        <br>
        <br>
</main>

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
