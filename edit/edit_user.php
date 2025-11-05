<?php
session_start();

include "../classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Imagination Invoice Example</title>
    <!-- For Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    
    <!-- CSS For Print Format -->
    <link rel="stylesheet" media="print" href="../invoiceprint.css">
    
    <!-- CSS For Invoice -->
    <link rel="stylesheet"  href="../invoice.css">

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.2.slim.js" integrity="sha256-OflJKW8Z8amEUuCaflBZJ4GOg4+JnNh9JdVfoV+6biw=" crossorigin="anonymous"></script>
    
    <!-- For Invoice  -->
    <script src="../invoice.js"></script>


</head>
<body>
<div class="container">
        <div class="card">
            <div class="card-header text-center">
                <h4>Edit User</h4>
            </div>
            <div class="card-body">
                <form action="../includes/userupdate.inc.php" method="POST">

                <?php
                    // Use PHP variables to set each URL parameter
                    $userID = isset($_GET['users_id']) ? $_GET['users_id'] : '';
                    $username = isset($_GET['username']) ? $_GET['username'] : '';
                    $password = isset($_GET['pwd']) ? $_GET['pwd'] : '';
                    $userType = isset($_GET['user_type']) ? $_GET['user_type'] : '';
                    ?>

                    <div class="mb-3">
                        <label for="editUserID" class="form-label">User ID</label>
                        <input type="text" class="form-control" id="editUserID" name="editUserID" value="<?php echo $userID; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="editUsername" name="editUsername" value="<?php echo $username; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editNewPassword" class="form-label">New Password</label>
                        <input type="text" class="form-control" id="editNewPassword" name="editNewPassword" value="" placeholder="New Password">
                    </div>
                    <div class="mb-3">
                        <label for="editPassword" class="form-label">Password</label>
                        <input type="text" class="form-control" id="editPassword" name="editPassword" value="<?php echo $password; ?>" readonly>
                    </div>
                    <div class="mb-3">
    <label for="editUserPosition" class="form-label">Status</label>
    <select class="form-select" id="editUserPosition" name="editUserPosition" required>
        <option value="admin" <?php echo ($userType === 'admin') ? 'selected' : ''; ?>>Admin</option>
        <option value="member" <?php echo ($userType === 'member') ? 'selected' : ''; ?>>Member</option>
    </select>
</div>

                    <!-- Add more fields as needed -->

                    <button class="button" type="submit" class="btn btn-primary" name="submitEditUser">Update User</button>
                </form>
            </div>
        </div>
    </div>






             </div>
          </div>

    </div>



    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>