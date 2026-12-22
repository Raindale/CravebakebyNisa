<?php
include('../conn/conn.php');

try {
    // Sanitize and validate input
    $menuID = htmlspecialchars($_POST['tbl_menu_id']);
    $menuName = htmlspecialchars($_POST['menu_name']);
    $price = floatval($_POST['price']);
    $description = htmlspecialchars($_POST['description']);
    $cakeType = htmlspecialchars($_POST['cake_type']); // Fetch cake variety from the form

    // Determine the correct table based on the cake type
    $table = '';
    switch ($cakeType) {
        case 'Bento Cakes': $table = 'bento'; break;
        case 'Cupcakes': $table = 'cupcake'; break;
        case 'Number Cakes': $table = 'numbercake'; break;
        case 'Round Cakes': $table = 'roundcake'; break;
        case 'Bulk Orders': $table = 'bulk'; break;
        default:
            throw new Exception("Invalid Cake Type!");
    }

    // Image handling
    $imageUpdated = false;
    if (!empty($_FILES['image']['name'])) {
        $menuImageName = $_FILES['image']['name'];
        $menuImageTmpName = $_FILES['image']['tmp_name'];
        $target_dir = "../images/";
        $target_file = $target_dir . basename($menuImageName);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowedFormats = ["jpg", "jpeg", "png", "gif"];

        // Validate image file
        if (!getimagesize($menuImageTmpName)) {
            throw new Exception("File is not a valid image.");
        }
        if (file_exists($target_file)) {
            throw new Exception("File already exists.");
        }
        if ($_FILES["image"]["size"] > 500000) {
            throw new Exception("File is too large. Maximum allowed size is 500KB.");
        }
        if (!in_array($imageFileType, $allowedFormats)) {
            throw new Exception("Invalid file format. Allowed formats are: jpg, jpeg, png, gif.");
        }

        // Move the uploaded file
        if (!move_uploaded_file($menuImageTmpName, $target_file)) {
            throw new Exception("Error uploading the file. Please try again.");
        }
        $imageUpdated = true;
    }

    // Prepare the SQL query
    $query = "UPDATE $table SET menu_name = :menuName, price = :price, description = :description";
    if ($imageUpdated) {
        $query .= ", image = :menuImage";
    }
    $query .= " WHERE id = :menuID"; // Adjust 'id' to match your table structure

    $stmt = $conn->prepare($query);
    $stmt->bindParam(':menuName', $menuName);
    $stmt->bindParam(':price', $price);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':menuID', $menuID);

    if ($imageUpdated) {
        $stmt->bindParam(':menuImage', $menuImageName);
    }

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>
                alert('Menu item updated successfully!');
                window.location.href = 'http://localhost/Cravebakebynisa_hostinger/admin.php';
              </script>";
        exit;
    } else {
        throw new Exception("Failed to update the menu item in the database.");
    }
} catch (Exception $e) {
    echo "<script>
            alert('Error: " . $e->getMessage() . "');
            window.location.href = 'http://localhost/Cravebakebynisa_hostinger/admin.php';
          </script>";
    exit;
}
?>
