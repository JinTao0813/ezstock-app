<?php 
session_start();

include "classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

// Include the classes
include "includes/productclass.inc.php";


// Instantiate the classes and pass the database connection
$productClass = new ProductClass($conn);


// Get product and supplier IDs
$productIDs = $productClass->getProductIDs();


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orders</title>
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
        <a href="sales.php" class="active">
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
        <h1>Sales</h1>
       
        <div class="search"> 
            <div class="search-container">
                <form action="/action_page.php">
                  <input type="insert" placeholder="Search.." name="search">
                  <button type="submit"></button>
                </form>
              </div>
              
        </div>
        <div class="recent-orders">
            <h2>Sales Lists</h2>
            <?php
// Include your database connection file here

// Fetch data from the purchaseorders table
$sql = "SELECT * FROM sales";
$result = $conn->query($sql);


// Include your database connection file here

// Fetch data from the purchaseorders table
$sql = "SELECT * FROM sales";
$result = $conn->query($sql);
$sql = "SELECT s.*, c.*, pr.product_name, pr.description, pr.unit, pr.unit_price
        FROM sales s
        JOIN clients c ON s.client_id = c.client_id
        JOIN products pr ON s.product_id = pr.product_id";

$result = $conn->query($sql);

?>

<table>
    <thead>
        <tr>
            <th>Sale ID</th>
            <th>Product ID</th>
            <th>Quantity Sold</th>
            <th>Sale Date</th>
            <th>Client ID</th>
            <th>Status</th>
            <th>Unit Price</th>
            <th>Sales Amount</th>


            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    <form action="includes/sales.inc.php" method="POST">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                ?>
                <tr>
                    <td><?php echo $row['sale_id']; ?></td>
                    <td><?php echo $row['product_id']; ?></td>
                    <td><?php echo $row['quantity_sold']; ?></td>
                    <td><?php echo $row['sale_date']; ?></td>
                    <td><?php echo $row['client_id']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td><?php echo $row['unit_price']; ?></td>
                    <td><?php echo $row['sales_amount']; ?></td>

                                        <!-- Hidden input to store supplier_id -->
                                        <input type="hidden" name="delete_sale_id" value="<?php echo $row['sale_id']; ?>">


                    <td style="width:8%">
                    <a href="print_sales.php?sale_id=<?php echo $row['sale_id']; ?>&product_id=<?php echo $row['product_id']; ?>
                    &quantity_sold=<?php echo $row['quantity_sold']; ?>&sale_date=<?php echo $row['sale_date']; ?>
                    &status=<?php echo $row['status']; ?>
                    &unit_price=<?php echo $row['unit_price']; ?>&sales_amount=<?php echo $row['sales_amount']; ?>
                    &product_name=<?php echo $row['product_name']; ?>&description=<?php echo $row['description']; ?>
                    &unit=<?php echo $row['unit']; ?>&client_id=<?php echo $row['client_id']; ?>
                    &client_name=<?php echo $row['client_name']; ?>&client_pic=<?php echo $row['client_pic']; ?>
                    &client_email=<?php echo $row['client_email']; ?>&client_contact=<?php echo $row['client_contact']; ?>
                    &client_address=<?php echo $row['client_address']; ?>">
                        <div class="edit">View</div>
                </a>

                    
                    <a href="edit/edit_sales.php?sale_id=<?php echo $row['sale_id']; ?>&product_id=<?php echo $row['product_id']; ?>
&quantity_sold=<?php echo $row['quantity_sold']; ?>&sale_date=<?php echo urlencode($row['sale_date']); ?>
&client_id=<?php echo $row['client_id']; ?>&status=<?php echo $row['status']; ?>
&unit_price=<?php echo $row['unit_price']; ?>&sales_amount=<?php echo $row['sales_amount']; ?>">
    <div class="edit">Edit</div>
    
</a>                        <button type="submit" name="delete" class="delete"><div>Delete</div></button>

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

<h2>Create Sales</h2>
<?php
include "includes/clientclass.inc.php";
?>
<div class="item add-product">
    <div>
        <table>
            <tbody>
                <tr>
                    <td>
                    <form action="includes/sales.inc.php" method="POST">

<h3>
    <!-- Select Client ID -->
    <label for="clientId">Select Client ID:</label>
    <select id="clientId" name="client_id" required>
        <?php
        $clientClass = new ClientClass($conn); // Replace with your actual database connection and class
        $clientIDs = $clientClass->getClientIDs();

        foreach ($clientIDs as $clientID) {
            $clientName = $clientClass->getClientName($clientID);
            echo "<option value=\"$clientID\">$clientID - $clientName</option>";
        }
        ?>
    </select><br>

    <!-- Select Product ID -->
    <label for="productId">Select Product ID:</label>
    <select id="productId" name="product_id" required>
        <?php
        $productClass = new ProductClass($conn); // Replace with your actual database connection and class

        foreach ($productIDs as $productID) {
            $productName = $productClass->getProductName($productID);
            echo "<option value=\"$productID\">$productID - $productName</option>";
        }
        ?>
    </select><br>

    <!-- Quantity Sold -->
    <label>Quantity Sold</label><br>
    <input type="number" name="quantity_sold" id="quantity_sold" min="1" placeholder="0" required><br>

    <!-- Sale Date -->
    <label>Sale Date</label><br>
    <input type="date" name="sale_date" id="sale_date" required><br>

    <!-- Status -->
    <label>Status</label><br>
    <select name="status" id="status" required>
        <option value="pending">Pending</option>
        <option value="sold">Sold</option>
    </select><br><br>

    <!-- ... (rest of the form) ... -->

    
    <input class="edit01" type="reset" value="Clear" id="breset" name="breset"><br><br>
        <button class="edit01" type="submit" name="submit">Create New Sale</button>
    

</form>

                </div>
            </div>
            
        </div>
    </div>
     </div>
     <script src="./index.js"></script>
    </body>
    </html>