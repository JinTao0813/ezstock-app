<?php
session_start();

include "classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

$sql = "SELECT * FROM suppliers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Suppliers</title>
<!-- MATERIAL CDN -->
<link rel="stylesheet" 
href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0">
<!-- STYLESHEET -->
<link rel="stylesheet" href="./style.css">
</head>
<body>
<div class="container">
<aside>
<div class="top">
<div class="logo">
<img src="./images/Logo1.png">
<h2>Ez<span class="danger">Stock</span></h2>
</div>
<div class="close" id="close-btn">
    <span class="material-symbols-outlined">close</span>
</div>
</div>
<div class="sidebar">
    <a href="index.php" class="">
        <span class="material-symbols-outlined">dashboard</span>
        <h3>Dashboard</h3>
        </a>
    <a href="product.php" >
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
    <a href="supplier.php" class="active">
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
    if(isset($_SESSION["userid"]))
    {
        ?>
    <a href="includes/logout.inc.php"><input type="submit" value="" class="btn btn-primary" name="submit">
        <span class="material-symbols-outlined">Logout</span>
        <h3>Logout</h3>
        </a>

        <?php
    }
    elseif (!isset($_SESSION['user_id'])){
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
        <h1>Suppliers</h1>
        <div class="search"> 
            <div class="search-container">
                <form action="/action_page.php">
                  <input type="insert" placeholder="Search.." name="search">
                  <button type="submit"></button>
                </form>
              </div>
        </div>
        <div class="recent-orders">
            <h2>Suppliers List</h2>
            <table>
                <thead>
                    <tr>
                        <th>Supplier ID</th>
                        <th>Supplier Name</th>
                        <th>Contact</th>
                        <th>Supplier Address</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <form action="includes/supplierupdate.inc.php" method="POST">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $row['supplier_id']; ?></td>
                    <td><?php echo $row['supplier_name']; ?></td>
                    <td><?php echo $row['contact_info']; ?></td>
                    <td><?php echo $row['supplier_address']; ?></td>
                    <td><?php echo $row['status']; ?></td>


                    <!-- Hidden input to store supplier_id -->
                    <input type="hidden" name="delete_supplier_id" value="<?php echo $row['supplier_id']; ?>">

                <td style="width:8%">
                    <a href="edit/edit_supplier.php?supplier_id=<?php echo $row['supplier_id']; ?>&supplier_name=<?php echo $row['supplier_name']; ?>
                    &contact_info=<?php echo $row['contact_info']; ?> &supplier_address=<?php echo $row['supplier_address']; ?>
                    &status=<?php echo $row['status']; ?>">
                        <div class="edit">Edit</div><br>
                        <button type="submit" name="delete" class="delete">Delete</button>
                </a></td>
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
                    <p>Hey, <b><?php echo $_SESSION["useruid"];?></b></p>
                    <small class="text-muted"><?php echo $_SESSION["userspos"];?></small>
                </div>
                <div class="profile-photo">
                    <img src="./images/profile2.jpg">
                </div>
            </div>
        </div>
        <!------------------ Enf of Top ------------------------>
        <div class="sales-analytics">

            <h2>Add Supplier</h2>

            <div class="item add-product">
                <div>
                    <table>
                        <tbody>
                        <tr>
                        <td>
                        <form action="includes/supplierupdate.inc.php" method="POST">
    <h3>
        <!-- Supplier Name -->
        <label>Supplier Name</label><br>
        <input type="text" name="supplier_name" id="supplier_name" required><br>

        <!-- Contact Information -->
        <label>Contact Information</label><br>
        <input type="text" name="contact_info" id="contact_info" required><br>

        <!-- Supplier Address -->
        <label>Supplier Address</label><br>
        <input type="text" name="supplier_address" id="supplier_address" required><br>

        <!-- Status -->
        <label>Status</label><br>
        <select name="status" id="status" required>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select><br><br>

        <input class="edit01" type="reset" value="Clear" id="breset" name="breset"><br><br>
        <button class="edit01" type="submit" name="submit">Create New Order</button>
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
        var row = $(this).closest('.supplier-row');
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
        var row = $(this).closest('.supplier-row');

        // Build the data object manually
        var formData = {
            supplier_id: row.find('td[data-column="supplier_id"] input').val(),
            supplier_name: row.find('td[data-column="supplier_name"] input').val(),
            contact_info: row.find('td[data-column="contact_info"] input').val(),
            status: row.find('td[data-column="status"] input').val(),
            action: 'update'
        };

        // Use AJAX to submit data to the database
        $.ajax({
            type: 'POST',
            url: 'includes/supplierupdate.inc.php',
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