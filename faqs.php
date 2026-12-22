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
        html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        overflow-x: hidden;
}

        body {
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        font-family: 'Poppins', sans-serif;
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
.nav-wrapper {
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
        main {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        color: #333;
        max-width: 800px;
        margin: 20px auto;
        padding: 20px;
        border-radius: 10px;
    }

    h2 {
        font-size: 36px;
        color: #F67280;
        text-align: center;
        margin-bottom: 20px;
    }

    h3 {
        font-size: 20px;
        color: #F67280;
        margin-bottom: 10px;
    }

    ul {
        list-style-type: disc;
        padding-left: 40px;
    }

    ul li {
        margin-bottom: 10px;
    }

    p {
        margin-bottom: 15px;
    }

    .section {
        margin-bottom: 30px;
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

/* Responsive Adjustments */
@media (max-width: 1024px) {
    .nav-wrapper {
        display: none;
        align-items: center;
        justify-content: space-between;
    }
    .navbutton-icon {
        font-size: 24px;
        padding-right: 15px;
        margin-top: 1px;
    }

    .user-icon {
        font-size: 20px;
    }

    .side-nav.active {
        left: 0;
    }

.side-nav {
        right: -250px;
    }

    .side-nav.active {
        right: 0;
    }


    #navbar1{
        flex-wrap: wrap;
    }

    

    .nav-links.active {
        display: flex;
    }

    .logo img {
        height: 50px;
    }

    #navbar1 a {
        font-size: 1rem;
    }

    .card {
        height: auto;
        margin: auto;
        width: 100%;
    }

    .card-img-top {
        height: 180px;
    }

    .menus {
        flex-direction: column;
        gap: 1rem;
    }

    .footer-links {
        flex-direction: column;
    }
}

@media (max-width: 768px) {
    .nav-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .side-nav {
        text-align: left;
    }

    .side-nav.active {
        right: 0;
    }

    .side-menu-btn {
        font-size: 19px;
        padding: 10px 14px; /* Adjust padding for smaller screens */
        text-align: left;
        padding-left: 16px;
    }
    #foodMenu h1 {
        font-size: 1.8rem;
    }

    .header {
        flex-wrap: wrap;
        text-align: center;
    }

    .logo {
        justify-content: center;
    }

    .nav-links {
        display:none;
    }

    .card {
        margin: auto;
        width: 100%;
    }

    .modal-content {
        width: 95%;
    }

    #footer {
        padding: 1rem;
    }
    
        #navbar1 {
        gap: 0.5rem; /* Reduce gap between items */
        padding: 0.5rem; /* Adjust padding */
    }

    #navbar1 a {
        font-size: 1rem; /* Reduce font size for smaller screens */
        padding: 0.4rem 0.8rem; /* Adjust padding */
    }
}

@media (max-width: 480px) {
    .navbar-brand {
        font-size: 1.2rem;
    }

    .burger-icon {
        font-size: 1.2rem;
    }

    .header {
        padding: 0.5rem;
    }

    #foodMenu h1 {
        font-size: 1.5rem;
    }

    .card {
        height: auto;
    }

    .card-img-top {
        height: 180px;
    }
}
N
                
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

<!-- FAQ'S -->
<main>
    <section class="faq-section">
        <div class="faqs">
            <h2>FAQs</h2>
            
            <div class="faq-item">
                <h3>Can I customize my cake?</h3>
                <p>Yes, you can customize your cake! Here are the customization options available:</p>
                <ul>
                    <li><strong>Design and Color:</strong> You can request changes to the design and color combination to match your preferences.</li>
                    <li><strong>Dedication:</strong> Add your personalized dedication, with a maximum of 30 characters.</li>
                    <li><strong>Additional Customization Requests:</strong> If you have specific customization ideas, let us know, and we’ll do our best to accommodate your request. Additional fees may apply depending on the complexity of the design.</li>
                </ul>
            </div>

            <div class="faq-item">
                <h3>Can we cancel, refund, change the date of pick-up, or change the design of the cake?</h3>
                <p>Please be reminded that we have a <strong>NO CANCELLATION, NO REFUND POLICY.</strong> Once payment is made, we can no longer refund your reservation fee.</p>
                <ul>
                    <li>Changing pick-up dates is <strong>not allowed.</strong></li>
                    <li>No changes are allowed to the cake design, cake details, reservation date, or shipping details after checkout.</li>
                </ul>
            </div>

            <div class="faq-item">
                <h3>What time can I pick up my cake?</h3>
                <p>Pick-up time of cakes is <strong>ONLY from 2:00 PM to 5:00 PM</strong> on the day of the reservation. Pick-up before 2:00 PM is <strong>NOT ALLOWED.</strong></p>
                <p>If you have time constraints, we recommend booking and picking up the cake on an earlier date.</p>
            </div>

            <div class="faq-item">
                <h3>Can I pick up my cake on a later date? What if I forget to pick up my cake?</h3>
                <p>Failure to pick up or receive the cake on the scheduled date will incur a storage fee of <strong>PHP 100 per day</strong>, for a maximum of seven (7) days.</p>
            </div>

            <div class="faq-item">
                <h3>I have multiple cake orders for one day. I want all cakes delivered by your partner courier to ONE destination. Do I have to pay the delivery fee per cake?</h3>
                <p>No. You do not have to pay the delivery fee per cake. Just pay for the delivery of one cake, and the rest can be picked up by the client or booked using your own courier.</p>
            </div>

            <div class="faq-item">
                <h3>Can I pick up my cake on an earlier date?</h3>
                <p>You cannot pick up your cake on an earlier date.</p>
            </div>
        </div>
    </section>
</main>

<!-- Footer -->
<footer id="footer">
    <p id="foot">&copy; 2024 Crave & Bake. All Rights Reserved.</p>
    <div class="footer-links">
        <a href="privacy-policy.php">Privacy Policy</a> 
        <a href="terms-and-condition.php">Terms & Conditions</a> 
        <a href="faqs.php">FAQs</a>
    </div>
</footer>

</body>
</html>
