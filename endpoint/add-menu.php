<?php
include('../conn/conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $menuName = $_POST['menu_name'];
    $price = isset($_POST['price']) && $_POST['price'] !== '' ? $_POST['price'] : NULL;
    $description = $_POST['description'];
    $cakeType = $_POST['cake_type'];
    $menuImageName = $_FILES['image']['name'];
    $menuImageTmpName = $_FILES['image']['tmp_name'];

    $target_dir = "../images/";
    $target_file = $target_dir . basename($menuImageName);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowedFormats = ["jpg", "jpeg", "png", "gif"];

    // File validation
    if (!in_array($imageFileType, $allowedFormats) || $_FILES["image"]["size"] > 5000000) {
        echo "<script>
                alert('Invalid file format or file size too large.');
                window.location.href = 'http://localhost/Cravebakebynisa_hostinger/admin.php';
              </script>";
        exit;
    }

    if (move_uploaded_file($menuImageTmpName, $target_file)) {
        // Generate ID based on cake type
        $prefix = "";
        $table = "";

        switch ($cakeType) {
            case 'Bento Cakes':
                $prefix = 'BC';
                $table = 'bento';
                break;
            case 'Cupcakes':
                $prefix = 'CC';
                $table = 'cupcake';
                break;
            case 'Number Cakes':
                $prefix = 'NC';
                $table = 'numbercake';
                break;
            case 'Round Cakes':
                $prefix = 'RC';
                $table = 'roundcake';
                break;
            case 'Bulk Orders':
                $prefix = 'BK';
                $table = 'bulk';
                break;
            default:
                echo "<script>
                        alert('Invalid cake type selected.');
                        window.location.href = 'http://localhost/Cravebakebynisa_hostinger/admin.php';
                      </script>";
                exit;
        }

        // Fetch the last inserted ID from the corresponding table
        $stmt = $conn->prepare("SELECT MAX(CAST(SUBSTRING(id, 3) AS UNSIGNED)) AS max_id FROM $table");
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $nextId = $result['max_id'] + 1;
        $newId = $prefix . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        // Insert into the specific table
        $stmt = $conn->prepare("INSERT INTO $table (id, image, menu_name, price, description) 
                                VALUES (:id, :menuImage, :menuName, :price, :description)");
        $stmt->bindParam(':id', $newId);
        $stmt->bindParam(':menuImage', $menuImageName);
        $stmt->bindParam(':menuName', $menuName);
        $stmt->bindParam(':price', $price, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Menu successfully added to $table.');
                    window.location.href = 'http://localhost/Cravebakebynisa_hostinger/admin.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Database insertion failed.');
                    window.location.href = 'http://localhost/Cravebakebynisa_hostinger/admin.php';
                  </script>";
        }
    } else {
        echo "<script>
                alert('Error uploading file.');
                window.location.href = 'http://localhost/Cravebakebynisa_hostinger/admin.php';
              </script>";
    }
}
?>
