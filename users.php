<?php
session_start();

include "classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

$sql = "SELECT * FROM users";
$result = $conn -> query ($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Page</title>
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
    echo '<a href="users.php" class="active">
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
        <h1>Admin Page</h1>
        <!------------------ End of Insights ------------------------>
        <div class="recent-orders">
            <h2>User Lists</h2>
            <table>
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Username</th>
                        <th>User Password</th>
                        <th>User Position</th>
                        <th>Action</th>
                        
                    </tr>
                </thead>
                <tbody>
                <form action="includes/userupdate.inc.php" method="post">

                <?php
          if (mysqli_num_rows($result) > 0) {
            // output data of each row
            while($row = mysqli_fetch_assoc($result)) {
              ?>
               <tr>

               <td>
    <?php echo $row['users_id'];?>
</td>
<td>
    <?php echo $row['username'];?>
</td>
<td>
    <?php echo $row['pwd'];?>
</td>
<td>
    <?php echo $row['user_type'];?>
</td>

                    <!-- Hidden input to store users_id -->
                    <input type="hidden" name="delete_users_id" value="<?php echo $row['users_id']; ?>">

<td style="width:8%">
                    <a href="edit/edit_user.php?users_id=<?php echo $row['users_id']; ?>&username=<?php echo $row['username']; ?>
&pwd=<?php echo $row['pwd']; ?>&user_type=<?php echo $row['user_type']; ?>">
    <div class="edit">Edit</div><br>
    <button type="submit" name="delete" class="delete">Delete</button>
</a>
</td>
                    </tr>
                    <?php }
        } else {
            echo "0 results";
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
            
            <h2>Add User</h2>

            <div class="item add-product">
                <div>
                    <table>
                        <tbody>
                            <tr>
                                <td>
                                    <form action="includes/userupdate.inc.php" method="POST">
                        <h3>
        <!-- Supplier Name -->
        <label>Username</label><br>
        <input type="text" name="newUsername" id="newUsername" required><br>

        <!-- Contact Information -->
        <label>Password</label><br>
                        <input type="password" name="newPassword" id="newPassword" min="6" maxlength="16"><br><br>


        <!-- Status -->
        <label>User Type</label><br>
        <select name="newUserPosition" id="newUserPosition" required>
            <option value="member">Member</option>
            <option value="admin">Admin</option>
        </select><br><br>
                        <input class="edit01" type="reset" value="Clear" id="breset" name="breset"><br><br>
                        <button class="edit01" type="submit" name="submit">Create New User</button>
                        
                        </h3>
                    
                        </form>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        
    
    
            
        </div>
    </div>
     </div>
     <script src="./index.js"></script>
    </body>
    </html>