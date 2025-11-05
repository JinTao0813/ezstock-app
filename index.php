<?php 
session_start();

include "classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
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
<a href="index.php">           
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
    <a href="index.php" class="active">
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
        <h1>Dashboard</h1>

        <div class="date">
            <input type="date">
        </div>

        <div class="insights">
            <div class="sales">
                <span class="material-symbols-outlined">monitoring</span>
                <div class="middle">
                    <div class="left" id="totalContainer">
                        <h3>Total Sales</h3>
                        <h1>$25,024</h1>
                        <h3>Total Expenses</h3>
                        <h1>$23,024</h1>
                        <h3>Total Profit</h3>
                        <h1>$5100,40</h1>
                    </div>
                    <canvas id="salesExpensesChart"></canvas>

                </div>
                <small class="text-muted">Last 24 Hours</small>
            </div>
            <!------------------ End of Sales ------------------------>
            
            <!------------------ End of Income ------------------------>
        </div>
        <!------------------ End of Insights ------------------------>

        <?php
// Fetch recent sales from the sales table, joined with the products table
$sql = "SELECT s.*, p.product_name FROM sales s
        JOIN products p ON s.product_id = p.product_id
        ORDER BY s.sale_date DESC LIMIT 5";
$result = $conn->query($sql);
?>
        <div class="recent-orders">
            <h2>Recent Sales</h2>
            <table>
                <thead>
                    <tr>
                    <th>Product Name</th>
                <th>Quantity Sold</th>
                <th>Sale Date</th>
                <th>Total Amount</th>
                        <th></th>
                    </tr>
                </thead>
                <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                <tbody>
                    <tr>
                        <td><?php echo $row['product_name']; ?></td>
                        <td><?php echo $row['quantity_sold']; ?></td>
                        <td><?php echo $row['sale_date']; ?></td>
                        <td><?php echo $row['sales_amount']; ?></td>
                    </tr>

                </tbody>
                </tr>
                <?php
                }
            } else {
                echo '<tr><td colspan="5">No records found</td></tr>';
            }
            ?>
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

        <!------------------ Enf of Top ------------------------>
<?php
        $sqltopSales="SELECT
    c.client_id,
    c.client_name,
    SUM(s.sales_amount) AS total_sales
FROM
    clients c
JOIN
    sales s ON c.client_id = s.client_id
GROUP BY
    c.client_id, c.client_name
ORDER BY
    total_sales DESC
LIMIT 3";
$resulttopSales = $conn->query($sqltopSales);

?>

        <div class="sales-analytics">
            <h2>Sales Analytics</h2>
            <div class="item online">
                <div class="icon">
                    <span class="material-symbols-outlined">shopping_cart</span>
                </div>
                <div class="right">
                <div class="info">
                    <h3>Top Client</h3>

                </div>
                <?php
if ($resulttopSales->num_rows > 0) {
    while ($row = $resulttopSales->fetch_assoc()) {
?>
                <h3><?php echo $row['client_name']?></h3>

                <?php
                }
            } else {
                echo '<tr><td colspan="5">No records found</td></tr>';
            }
            ?>
                </div>
            </div>

        </div>
    </div>
     </div>
     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
     <script src="./index.js"></script>

<!-- Include fetch_totals.js first -->
<script src="fetch_totals.js"></script>

<!-- Include chart_creation.js next -->
<script src="chart_creation.js"></script>




    </body>



    </html>