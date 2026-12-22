<?php
header('Content-Type: application/json');
include('../conn/conn.php');


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $menuID = $_POST['tbl_menu_id'];
    $cakeType = $_POST['cake_type'];

   


    // Set the table name based on the cake type
    $table = '';
    switch ($cakeType) {
        case 'Bento Cakes':
            $table = 'bento';
            break;
        case 'Cupcakes':
            $table = 'cupcake';
            break;
        case 'Number Cakes':
            $table = 'numbercake';
            break;
        case 'Round Cakes':
            $table = 'roundcake';
            break;
        case 'Bulk Orders':
            $table = 'bulk';
            break;
        default:
            echo "<script>
                    alert('Invalid cake type selected.');
                    window.location.href = 'http://localhost/Cravebakebynisa_hostinger/admin.php';
                  </script>";
            exit;
    }

    // Prepare the SQL query to delete the menu item
    try{
    $stmt = $conn->prepare("DELETE FROM $table WHERE id = :menuID");
    $stmt->bindParam(':menuID', $menuID, PDO::PARAM_STR);
    $stmt->execute();

    echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

    // Execute the delete query
  
?>
 