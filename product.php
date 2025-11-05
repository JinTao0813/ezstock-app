<?php
session_start();

include "classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <!-- MATERIAL CDN -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0">
    <!-- STYLESHEET -->
    <link rel="stylesheet" href="./style.css">
</head>

<body>
    <div class="container">
        <aside>
            <div class="top">
                <a href="product.php">           
<div class="logo">
<img src="./images/Logo1.png">
<h2>Ez<span class="danger">Stock</span></h2>
</div>
</a>
                <div class="close" id="close-btn">
                    <span class="material-symbols-outlined">close</span>
                </div>
            </div>
            <div class="sidebar">
                <a href="index.php" class="">
                    <span class="material-symbols-outlined">dashboard</span>
                    <h3>Dashboard</h3>
                </a>
                <a href="product.php" class="active">
                    <span class="material-symbols-outlined">inventory_2</span>
                    <h3>Product</h3>
                </a>
                <a href="category.php">
                    <span class="material-symbols-outlined">category</span>
                    <h3>Categories</h3>
                </a>
                <a href="order.php">
                <span class="material-symbols-outlined">receipt_long</span>
                    <h3>Orders</h3>
                </a>
                <a href="sales.php">
        <span class="material-symbols-outlined">monetization_on</span>
        <h3>Sales</h3>
        </a>
                <a href="supplier.php">
                    <span class="material-symbols-outlined">perm_contact_calendar</span>
                    <h3>Supplier</h3>
                </a>
                <a href="clients.php">
        <span class="material-symbols-outlined">groups</span>
        <h3>Clients</h3>
        </a>

                <?php
                if (isset($_SESSION['userspos']) && $_SESSION['userspos'] === 'admin') {
                    // User is an admin, so display the "Manage Users" link
                    echo '<a href="users.php" class="">
        <span class="material-symbols-outlined">manage_accounts</span>
        <h3>Manage Users</h3>
    </a>';
                }
                ?>

                <?php
                if (isset($_SESSION["userid"])) {
                ?>
                    <a href="includes/logout.inc.php"><input type="submit" value="" class="btn btn-primary" name="submit">
                        <span class="material-symbols-outlined">Logout</span>
                        <h3>Logout</h3>
                    </a>

                <?php
                } elseif (!isset($_SESSION['user_id'])) {
                    // User is not logged in, redirect to the login page
                    header('Location: login.php');


                ?>

                    <a href="login.php">
                        <span class="material-symbols-outlined">Login</span>
                        <h3>Login</h3>
                    </a>
                <?php
                }
                ?>
            </div>
        </aside>
        <!------------------- STYLESHEET ------------------->
        <main>
            <h1>Product</h1>
            <div class="search">
                <div class="search-container">
                    <form action="/action_page.php">
                        <input type="insert" placeholder="Search.." name="search">
                        <button type="submit"></button>
                    </form>
                </div>
            </div>
            <div class="recent-orders">
                <h2>Product Lists</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Unit</th>
                            <th>Unit Price</th>
                            <th>Quantity</th>
                            <th>Category ID</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <form action="includes/productupdate.inc.php" method="POST">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $row['product_id']; ?></td>
                    <td><?php echo $row['product_name']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td><?php echo $row['unit']; ?></td>
                    <td><?php echo $row['unit_price']; ?></td>
                    <td class="<?php $isLowQuantity = ($row['quantity'] < 5); echo ($isLowQuantity) ? 'low-quantity' : ''; ?>"><?php echo $row['quantity']; ?></td> <!-- Display supplier name -->
                    <td><?php echo $row['category_id']; ?></td> <!-- Display supplier address -->
                    <td><?php echo $row['status']; ?></td>


                                        <!-- Hidden input to store supplier_id -->
                                        <input type="hidden" name="delete_product_id" value="<?php echo $row['product_id']; ?>">

                <td style="width:8%">
                <a href="edit/edit_product.php?product_id=<?php echo $row['product_id']; ?>&product_name=<?php echo $row['product_name']; ?>
&description=<?php echo $row['description']; ?>&unit=<?php echo $row['unit']; ?>
&unit_price=<?php echo $row['unit_price']; ?>&quantity=<?php echo $row['quantity']; ?>
&category_id=<?php echo $row['category_id']; ?>&status=<?php echo $row['status']; ?>">
    <div class="edit">Edit</div><br>
    <button type="submit" name="delete" class="delete">Delete</button>
</a>
</td>
                </tr>
            <?php
            }
        } else {
            echo '<tr><td colspan="10">No records found</td></tr>';
        }
        ?>
        </form>
    </tbody>

                </table>
                <a href="#">Show All</a>
            </div>


        </main>
        <!------------------ End of Main ------------------------>
        <div class="right">
            <div class="top">
                <button id="menu-btn">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="theme-toggler">
                    <span class="material-symbols-outlined active">light_mode</span>
                    <span class="material-symbols-outlined">dark_mode</span>
                </div>
                <div class="profile">
                    <div class="info">
                        <p>Hey, <b>
                                <?php echo $_SESSION["useruid"]; ?>
                            </b></p>
                        <small class="text-muted">
                            <?php echo $_SESSION["userspos"]; ?>
                        </small>
                    </div>
                    <div class="profile-photo">
                        <img src="./images/profile2.jpg">
                    </div>
                </div>
            </div>
            <!------------------ Enf of Top ------------------------>
            <div class="sales-analytics">

                <h2>Add Product</h2>

                <div class="item add-product">
                    <div>
                        <table>
                            <tbody>
                                <tr>
                                    <td>
                                    <form action="includes/productupdate.inc.php" method="POST">
    <h3>
        <!-- Product Name -->
        <label>Product Name</label><br>
        <input type="text" name="product_name" id="product_name" required><br>

<!-- Select Category -->
<label for="category_id">Category</label><br>
<select name="category_id" id="category_id" required>
    <?php
    include "includes/categoryclass.inc.php";
    $categoryClass = new CategoryClass($conn); // Replace with your actual database connection
    $categories = $categoryClass->getCategories();

    foreach ($categories as $category) {
        echo "<option value=\"{$category['category_id']}\">{$category['category_id']} - {$category['category_name']}</option>";
    }
    ?>
</select><br>


        <!-- Quantity -->
        <label>Quantity</label><br>
        <input type="number" name="quantity" id="quantity" min="1" placeholder="0" required><br>

        <!-- Description -->
        <label>Description</label><br>
        <textarea name="description" id="description" rows="4" maxlength="2000" required placeholder="e.g., "></textarea><br>

        <!-- Price -->
        <label>Price (RM)</label><br>
        <input type="number" name="unit_price" id="unit_price" required step="0.01" min="0" placeholder="0.00"><br>

                <!-- Unit -->
                <label>Unit</label><br>
        <input type="text" name="unit" id="unit" required><br>

        <!-- Status -->
        <label for="status">Status</label><br>
        <select name="status" id="status" required>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select><br><br>

        <input class="edit01" type="reset" value="Clear" id="breset" name="breset"><br><br>
        <button class="edit01" type="submit" name="submit">Add Product</button>
    </h3>
</form>
            </div>
            </td>
            </tr>
            </tbody>
            </table>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
$(document).ready(function() {
    $('.edit-button').click(function() {
        var row = $(this).closest('.product-row');
        var isEditMode = row.hasClass('edit-mode');

        // Toggle the edit-mode class
        row.toggleClass('edit-mode');

        // Toggle the visibility of buttons based on edit mode
        row.find('.edit-button').toggle(!isEditMode);
        row.find('.update-button').toggle(isEditMode);

        // Toggle the content between text and input fields
        row.find('td[data-column]').each(function() {
            var cell = $(this);
            var text = cell.text().trim();

            if (isEditMode) {
                // In edit mode: replace text with input fields
                cell.html('<input type="text" name="' + cell.data('column') + '" value="' + text + '">');
            } else {
                // In normal mode: replace input fields with text
                cell.html(text);
            }
        });
    });

    $('.update-button').click(function() {
        var row = $(this).closest('.product-row');

        // Build the data object manually
        var formData = {
            product_id: row.find('td[data-column="product_id"] input').val(),
            product_name: row.find('td[data-column="product_name"] input').val(),
            description: row.find('td[data-column="description"] input').val(),
            unit: row.find('td[data-column="unit"] input').val(),
            unit_price: row.find('td[data-column="unit_price"] input').val(),
            quantity: row.find('td[data-column="quantity"] input').val(),
            category_id: row.find('td[data-column="category_id"] input').val(),
            action: 'update'
        };

        // Use AJAX to submit data to the database
        $.ajax({
            type: 'POST',
            url: 'includes/productupdate.inc.php',
            data: formData,
            success: function(response) {
                // Handle the response from the server if needed
                console.log(response);

                // Optionally, you can reload the page or update the UI as necessary
                // window.location.reload();
            },
            error: function(error) {
                console.error('Error submitting data:', error);
            }
        });
    });
});




    </script>










    <script src="./index.js"></script>
</body>

</html>