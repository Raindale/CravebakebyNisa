<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>

    <!-- CSS -->
    <link rel="stylesheet" href="admin.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    
    <style>
        html {
            scroll-behavior: smooth;
        }

        .main {
            display: flex;
            justify-content: center;
            align-items: center;
            height: flex;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .manage-menu-container > h2 {
            color: rgb(255, 255, 255);
            text-shadow: 2px 2px rgb(100, 100, 100);
        }

        table {
            color: rgb(255, 255, 255) !important;
        }

        .img-fluid {
            height: 80px;
            width: 120px;
            object-fit: cover;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark" id="navbar-header">
    <a class="navbar-brand ml-3" href="#">Product Management</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="./Admin/admin_orders.php">Home</a>
            </li>
        </ul>
    </div>
</nav>

<div class="main">
    <div class="manage-menu-container">
        <h2>Manage Cake</h2>

        <div class="menu-container">
            <button type="button" class="btn btn-secondary" data-toggle="modal" data-target="#addMenuModal">Add Product</button>

            <!-- Add Menu Modal -->
            <div class="modal fade" id="addMenuModal" tabindex="-1" aria-labelledby="addMenu" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addMenu">Add Product</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="endpoint/add-menu.php" method="POST" class="add-form" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label for="cakeType">Cake Variety:</label>
                                    <select class="form-control" id="cakeType" name="cake_type" required>
                                        <option value="Bento Cakes">Bento Cakes</option>
                                        <option value="Cupcakes">Cupcakes</option>
                                        <option value="Number Cakes">Number Cakes</option>
                                        <option value="Round Cakes">Round Cakes</option>
                                        <option value="Bulk Orders">Bulk Cakes</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="image">Menu Image:</label>
                                    <input type="file" class="form-control-file" id="image" name="image" required>
                                </div>
                                <div class="form-group">
                                    <label for="menuName">Menu Name:</label>
                                    <input type="text" class="form-control" id="menuName" name="menu_name" required>
                                </div>
                                <div class="form-group">
                                    <label for="price">Price: ₱</label>
                                    <input type="number" class="form-control" id="price" name="price">
                                </div>
                                <div class="form-group">
                                    <label for="description">Description:</label>
                                    <textarea class="form-control" name="description" id="description" cols="30" rows="8"></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-dark">Add</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Menu Modal -->
            <div class="modal fade" id="updateMenuModal" tabindex="-1" aria-labelledby="updateMenu" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="updateMenu">Update Menu</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form action="endpoint/update-menu.php" method="POST" class="add-form" enctype="multipart/form-data">
                                <input type="hidden" class="form-control-file" id="updateMenuID" name="tbl_menu_id" required>

                                <div class="form-group">
                                    <label for="updateCakeType">Cake Variety:</label>
                                    <select class="form-control" id="updateCakeType" name="cake_type" required>
                                        <option value="Bento Cakes">Bento Cakes</option>
                                        <option value="Cupcakes">Cupcakes</option>
                                        <option value="Number Cakes">Number Cakes</option>
                                        <option value="Round Cakes">Round Cakes</option>
                                        <option value="Bulk Cakes">Bulk Cakes</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="updateImage">Menu Image:</label>
                                    <input type="file" class="form-control-file" id="updateImage" name="image">
                                </div>
                                <div class="form-group">
                                    <label for="updateMenuName">Menu Name:</label>
                                    <input type="text" class="form-control" id="updateMenuName" name="menu_name" required>
                                </div>
                                <div class="form-group">
                                    <label for="updatePrice">Price: ₱</label>
                                    <input type="number" class="form-control" id="updatePrice" name="price">
                                </div>
                                <div class="form-group">
                                    <label for="updateDescription">Description:</label>
                                    <textarea class="form-control" name="description" id="updateDescription" cols="30" rows="8"></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-dark">Save changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

  
                <?php
include '../Cravebakebynisa_hostinger/conn/conn.php'; // Database connection

// Fetch the selected cake type, default to 'Bento Cakes'
$cakeType = isset($_GET['cake_type']) ? $_GET['cake_type'] : 'Bento Cakes'; 
$table = '';

// Determine the table name based on the selected cake type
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
        $table = 'bento'; // Default fallback
        break;
}

// Prepare and execute the SQL query
$stmt = $conn->prepare("SELECT * FROM $table");  
$stmt->execute();
$result = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <style>
        /* Add your custom CSS styles here */
        .img-fluid {
            max-width: 150px;
            height: auto;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <!-- Cake Type Filter Form -->
    <form method="GET" action="admin.php">
        <div class="mb-3">
            <label for="cakeTypeFilter" class="form-label">Select Cake Type:</label>
            <select name="cake_type" id="cakeTypeFilter" class="form-select" onchange="this.form.submit()">
                <option value="Bento Cakes" <?= $cakeType === 'Bento Cakes' ? 'selected' : '' ?>>Bento Cakes</option>
                <option value="Cupcakes" <?= $cakeType === 'Cupcakes' ? 'selected' : '' ?>>Cupcakes</option>
                <option value="Number Cakes" <?= $cakeType === 'Number Cakes' ? 'selected' : '' ?>>Number Cakes</option>
                <option value="Round Cakes" <?= $cakeType === 'Round Cakes' ? 'selected' : '' ?>>Round Cakes</option>
                <option value="Bulk Orders" <?= $cakeType === 'Bulk Orders' ? 'selected' : '' ?>>Bulk Orders</option>
            </select>
        </div>
    </form>

    <!-- Table to Display Menu Items -->
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Menu ID</th>
                <th>Image</th>
                <th>Menu Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Variety</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            // Loop through the fetched results and display each item
            foreach ($result as $row) {
                $menuID = $row['id'];
                $image = $row['image'];
                $menuName = htmlspecialchars($row['menu_name']);
                $price = $row['price'];
                $description = htmlspecialchars($row['description']);
            ?>
                <tr id="row-<?= $menuID ?>">
                    <th><?= $menuID ?></th>
                    <td><img src="images/<?= htmlspecialchars($image) ?>" class="img-fluid" alt="Menu Image"></td>
                    <td class="menu-name"><?= $menuName ?></td>
                    <td class="menu-price">₱<?= number_format($price, 2) ?></td>
                    <td class="menu-description"><?= $description ?></td>
                    <td><?= $cakeType ?></td>
                    <td>
                        <button type="button" class="btn btn-secondary" onclick="updateMenu('<?= $menuID ?>', '<?= $cakeType ?>')"><i class="fa fa-pencil"></i></button>
                        <button type="button" class="btn btn-danger" onclick="deleteMenu('<?= $menuID ?>', '<?= $cakeType ?>')"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>
            <?php } ?>
            
        </tbody>
    </table>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>



<script>

function updateMenu(id, cakeType) {
    const row = $(`#row-${id}`);
    $("#updateMenuModal").modal("show");

    $("#updateMenuID").val(id);
    $("#updateMenuName").val(row.find(".menu-name").text());
    $("#updatePrice").val(row.find(".menu-price").text().replace('₱', '').trim());
    $("#updateDescription").val(row.find(".menu-description").text());
    $("#updateCakeType").val(cakeType);
}



function deleteMenu(id,  cakeType) {
    if (confirm("Are you sure you want to delete this menu?")) {
        $.post("endpoint/delete-menu.php",{ tbl_menu_id: id, cake_type: cakeType }, function (response) {
            if (response.success) {
                alert("Menu successfully deleted.");
                location.reload();
            } else {
                alert("Error deleting menu: " + response.message);
            }
        }, "json").fail(function () {
            alert("Request failed. Please try again.");
        });
    }
}
</script>

</body>
</html>
