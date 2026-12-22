<?php

include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];

if(!isset($admin_id)){
    header('location:admin_login.php');
    exit();
};



if(isset($_POST['add_product'])){
    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $price = $_POST['price'];
    $price = filter_var($price, FILTER_SANITIZE_STRING);

    $image = $_FILES['image']['name'];
    $image = filter_var($image, FILTER_SANITIZE_STRING);
    $image_size = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = '../uploaded_img/'.$image;

    $select_product = $conn ->prepare("SELECT * FROM `products` WHERE name = ?");
    $select_product->execute([$name]);

    // if product name already exist
    if($select_product->rowCount() > 0)
    {
        $message[]= 'Product name already exist!';
    }
    else
    {
        if($price <= 0)
        {
            $message [] = 'Price must greater than 0';
        }
        else
        {
            $insert_product = $conn->prepare("INSERT INTO `products`(name, price, image) VALUES(?, ?, ?)");
            $insert_product->execute([$name, $price, $image]);
            move_uploaded_file($image_tmp_name,$image_folder);
            $message[] = 'New product added!';
        }
    }
}

if(isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
    // Checks the product image to check if it's used elsewhere
    $delete_product_image = $conn->prepare("SELECT image FROM `products` WHERE id = ?");
    $delete_product_image->execute([$delete_id]);
    $fetch_delete_image = $delete_product_image->fetch(PDO::FETCH_ASSOC);
    $image_to_delete = $fetch_delete_image['image'];

    // Checks if the image is used by any other product
    $check_image_usage = $conn->prepare("SELECT COUNT(*) FROM `products` WHERE image = ?");
    $check_image_usage->execute([$image_to_delete]);
    $image_usage_count = $check_image_usage->fetchColumn();

    // Only delete the image file if it's not used elsewhere
    if ($image_usage_count <= 1 && file_exists('uploaded_img/' . $image_to_delete)) {
        unlink('uploaded_img/' . $image_to_delete);
    }

    // Delete the product
    $delete_product = $conn->prepare("DELETE FROM `products` WHERE id = ?");
    $delete_product->execute([$delete_id]);
    //$delete_cart = $conn->prepare("DELETE FROM `cart` WHERE pid = ?");
    //$delete_cart->execute([$delete_id]);

    header('location:admin_products.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <script>
        // Detect if the page is loaded from the back/forward cache
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                // Reload the page
                window.location.reload();
            }
        });
    </script>
    <!--font awesome for icons-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<?php include 'admin_header.php' ?>

<section class="add-products">
    <h1 class="heading">Add products</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="text" class="box" required maxlength="100" placeholder="Enter product name" name="name">
        <input type="number" min="1" class="box" required max="9999999" placeholder="Enter product price"
        onkeypress="if(this.value.length == 10) return false;" name="price">
        <input type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="box" required>
        <input type="submit" value="add product" class="btn" name="add_product">
    </form>
</section>

<section class="show-products">
    <h1 class="heading">Products Added</h1>

    <div class="box-container">


        <?php
            $select_products = $conn->prepare("SELECT * FROM `products`");
            $select_products->execute();
            if($select_products->rowCount() > 0)
            {
                while($fetch_products = $select_products->fetch(PDO:: FETCH_ASSOC)){
            
        ?>
        <div class="box">
            <div class="price">₱<?= $fetch_products['price']; ?>/-</div>
            <img src="../uploaded_img/<?= $fetch_products['image']; ?>" alt="">
            <div class="name"><?= $fetch_products['name']; ?></div>
            <div class="flex-btn">
                <a href="admin_product_update.php?update=<?= $fetch_products['id']; ?>" class="option-btn">Update</a>
                <a href="admin_products.php?delete=<?= $fetch_products['id']; ?>" class="delete-btn" onclick="return confirm('Delete this product?');">Delete</a>
            </div>
        </div>

        <?php
            }
        } else
            {
                echo '<p class="empty">No products added yet</p>';
            }
        ?>
    </div>

</section>

<script src="admin_script.js"></script>
</body>
</html>