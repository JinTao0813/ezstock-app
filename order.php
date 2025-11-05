<?php
session_start();

include "classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

// Include the classes
include "includes/productclass.inc.php";
include "includes/supplierclass.inc.php";

// Instantiate the classes and pass the database connection
$productClass = new ProductClass($conn);
$supplierClass = new SupplierClass($conn);

// Get product and supplier IDs
$productIDs = $productClass->getProductIDs();
$supplierIDs = $supplierClass->getSupplierIDs();

// Function to generate a random purchase order number
function generateRandomPurchaseOrderNumber()
{
    $characters = '0123456789';
    $length = 8;
    $randomString = '';

    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }

    return $randomString;
}

// Generate a random purchase order number
$purchaseOrderNumber = generateRandomPurchaseOrderNumber();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>
    <!-- MATERIAL CDN -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0">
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
                <a href="product.php">
                    <span class="material-symbols-outlined">inventory_2</span>
                    <h3>Product</h3>
                </a>
                <a href="category.php">
                    <span class="material-symbols-outlined">category</span>
                    <h3>Categories</h3>
                </a>
                <a href="order.php" class="active">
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
            <h1>Order</h1>

            <div class="search">
                <div class="search-container">
                    <form action="/action_page.php">
                        <input type="insert" placeholder="Search.." name="search">
                        <button type="submit"></button>
                    </form>
                </div>

            </div>
            <div class="recent-orders">
                <h2>Order Lists</h2>
                <?php
                // Include your database connection file here

                // Fetch data from the purchaseorders table
                $sql = "SELECT * FROM purchaseorders";
                $result = $conn->query($sql);

                $sql = "SELECT p.*, s.supplier_name, s.supplier_address, s.contact_info, pr.product_name, pr.description, pr.unit, pr.unit_price
        FROM purchaseorders p
        JOIN suppliers s ON p.supplier_id = s.supplier_id
        JOIN products pr ON p.product_id = pr.product_id";
                $result = $conn->query($sql);
                ?>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product ID</th>
                            <th>Quantity</th>
                            <th>Purchase Date</th>
                            <th>Supplier ID</th>
                            <th>Supplier Name</th> <!-- New column for supplier name -->
                            <th>Supplier Address</th> <!-- New column for supplier address -->
                            <th>Status</th>
                            <th>Purchase Order Number</th>
                            <th>Total Amount</th>



                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <form action="includes/orders.inc.php" method="POST">
                        <?php
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                        ?>
                                <tr>
                                    <td><?php echo $row['purchase_id']; ?></td>
                                    <td><?php echo $row['product_id']; ?></td>
                                    <td><?php echo $row['quantity_purchased']; ?></td>
                                    <td><?php echo $row['purchase_date']; ?></td>
                                    <td><?php echo $row['supplier_id']; ?></td>
                                    <td><?php echo $row['supplier_name']; ?></td> <!-- Display supplier name -->
                                    <td><?php echo $row['supplier_address']; ?></td> <!-- Display supplier address -->
                                    <td><?php echo $row['status']; ?></td>
                                    <td><?php echo $row['purchase_order_number']; ?></td>
                                    <td><?php echo $row['expenses_amount']; ?></td>


                    <!-- Hidden input to store supplier_id -->
                    <input type="hidden" name="delete_purchase_id" value="<?php echo $row['purchase_id']; ?>">

                                    <td style="width:8%">
                                        <a href="print_order.php?purchase_id=<?php echo $row['purchase_id']; ?>&product_id=<?php echo $row['product_id']; ?>&quantity=<?php echo $row['quantity_purchased']; ?>&purchase_date=<?php echo $row['purchase_date']; ?>&supplier_id=<?php echo $row['supplier_id']; ?>&status=<?php echo $row['status']; ?>&purchase_order_number=<?php echo $row['purchase_order_number']; ?>&supplier_name=<?php echo $row['supplier_name']; ?>&supplier_address=<?php echo $row['supplier_address']; ?>&purchase_date=<?php echo $row['purchase_date']; ?> &contact_info=<?php echo $row['contact_info']; ?>&product_name=<?php echo $row['product_name']; ?>&description=<?php echo $row['description']; ?>&unit=<?php echo $row['unit']; ?>&unit_price=<?php echo $row['unit_price']; ?>&expenses_amount=<?php echo $row['expenses_amount']; ?>">
                                            <div class="edit">View</div>
                                        </a>

                                        <a href="edit/edit_order.php?purchase_id=<?php echo $row['purchase_id']; ?>&product_id=<?php echo $row['product_id']; ?>&quantity_purchased=<?php echo $row['quantity_purchased']; ?>&purchase_date=<?php echo $row['purchase_date']; ?>&supplier_id=<?php echo $row['supplier_id']; ?>&status=<?php echo $row['status']; ?>&purchase_order_number=<?php echo $row['purchase_order_number']; ?>&supplier_name=<?php echo $row['supplier_name']; ?>&supplier_address=<?php echo $row['supplier_address']; ?>&purchase_date=<?php echo $row['purchase_date']; ?>">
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
                        <p>Hey, <b><?php echo $_SESSION["useruid"]; ?></b></p>
                        <small class="text-muted"><?php echo $_SESSION["userspos"]; ?></small>
                    </div>
                    <div class="profile-photo">
                        <img src="./images/profile2.jpg">
                    </div>
                </div>
            </div>
            <!------------------ Enf of Top ------------------------>
            <div class="sales-analytics">

                <h2>Create Order</h2>

                <div class="item add-product">
                    <div>
                        <table>
                            <tbody>
                                <tr>
                                    <td>
<form action="includes/orders.inc.php" method="POST">

    <h3>
        <!-- Purchase Order Number -->
        <label>Purchase Order Number</label><br>
        <input type="text" name="purchase_order_number" id="purchase_order_number" value="<?php echo $purchaseOrderNumber; ?>" readonly><br>

        <!-- Select Product ID -->
        <label for="productId">Select Product ID:</label>
<select id="productId" name="product_id" required>
    <?php
    $productClass = new ProductClass($conn); // Replace with your actual database connection

    foreach ($productIDs as $productID) {
        $productName = $productClass->getProductName($productID);
        echo "<option value=\"$productID\">$productID - $productName</option>";
    }
    ?>
</select><br>

        <!-- Quantity Purchased -->
        <label>Quantity Purchased</label><br>
        <input type="number" name="quantity_purchased" id="quantity_purchased" min="1" placeholder="0" required><br>

        <!-- Purchase Date -->
        <label>Purchase Date</label><br>
        <input type="date" name="purchase_date" id="purchase_date" required><br>

        <!-- Select Supplier ID -->
        <label for="supplierId">Select Supplier ID:</label>
        <select id="supplierId" name="supplier_id" required>
    <?php
    $supplierClass = new SupplierClass($conn); // Replace with your actual database connection

    foreach ($supplierIDs as $supplierID) {
        $supplierName = $supplierClass->getSupplierName($supplierID);
        echo "<option value=\"$supplierID\">$supplierID - $supplierName</option>";
    }
    ?>
</select><br>

        <!-- Status -->
        <label>Status</label><br>
        <select name="status" id="status" required>
            <option value="pending">Pending</option>
            <option value="delivered">Delivered</option>
        </select><br><br>

        <!-- ... (rest of the form) ... -->

        <input class="edit01" type="reset" value="Clear" id="breset" name="breset"><br><br>
        <button class="edit01" type="submit" name="submit">Create New Order</button>
            

    </h3>
</form>


                    </div>
                </div>

            </div>
        </div>
    </div>
    <script src="./index.js"></script>

</body>

</html>