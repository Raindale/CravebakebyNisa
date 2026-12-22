<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Account</title>
    <!-- Include Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* General styles */
        .body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f9f9f9;
        }

        /* Menu bar styles */
        .menu-bar-1 {
            position: fixed;
            top: 10px;
            right: 10px;
            cursor: pointer;
            background-color: #333;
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
            background-color: #fff;
            color: #333;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 5px;
            width: 300px;
            height: auto;
            padding: 10px;
            overflow-y: auto;
        }

        .toggle-menu-1 a {
            text-decoration: none;
            color: #333;
            display: block;
            padding: 10px;
            border-bottom: 1px solid #f0f0f0;
        }

        .toggle-menu-1 a:last-child {
            border-bottom: none;
        }

        .toggle-menu-1 a:hover {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>

    <!-- Menu bar with Font Awesome icon -->
    <div class="body">
        <div class="menu-bar-1" id="menuBar1">
            <i class="fas fa-bars"></i> <!-- Font Awesome bar icon -->
        </div>

        <!-- Toggle menu -->
        <div class="toggle-menu-1" id="toggleMenu1">
            <p><strong>Username: <?php echo htmlspecialchars($user['firstname']) . " " . htmlspecialchars($user['lastname']); ?></strong></p>
            <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
            <p>Contact: <?php echo htmlspecialchars($user['contact']); ?></p>

            <?php if (!empty($user['address'])): ?>
                <p>Address: <?php echo htmlspecialchars($user['address']); ?></p>
            <?php endif; ?>

            <a href="edit_profile.php"> <i class="fas fa-pencil-alt"></i> Edit Profile</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <script>
        // JavaScript for toggling the menu
        const menuBar1 = document.getElementById('menuBar1');
        const toggleMenu1 = document.getElementById('toggleMenu1');

        menuBar1.addEventListener('click', () => {
            // Toggle the display of the menu
            toggleMenu1.style.display = toggleMenu1.style.display === 'block' ? 'none' : 'block';
        });

        // Close the menu when clicking outside of it
        document.addEventListener('click', (event) => {
            if (!menuBar1.contains(event.target) && !toggleMenu1.contains(event.target)) {
                toggleMenu1.style.display = 'none';
            }
        });
    </script>
</body>
</html>
