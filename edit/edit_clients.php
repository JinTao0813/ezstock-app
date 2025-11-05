<?php

session_start();

include "../classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

// Retrieve values from URL parameters
$clientId = isset($_GET['client_id']) ? $_GET['client_id'] : '';
$clientName = isset($_GET['client_name']) ? $_GET['client_name'] : '';
$clientPic = isset($_GET['client_pic']) ? $_GET['client_pic'] : '';
$clientEmail = isset($_GET['client_email']) ? $_GET['client_email'] : '';
$clientContact = isset($_GET['client_contact']) ? $_GET['client_contact'] : '';
$clientAddress = isset($_GET['client_address']) ? $_GET['client_address'] : '';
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
                <h4>Edit Supplier</h4>
            </div>
            <div class="card-body">
                <form action="../includes/clientsupdate.inc.php" method="POST">


                <div class="mb-3">
                        <label for="client_id" class="form-label">Supplier ID</label>
                        <input type="text" class="form-control" id="client_id" name="client_id" value="<?php echo $clientId; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="client_name" class="form-label">Supplier Name</label>
                        <input type="text" class="form-control" id="client_name" name="client_name" value="<?php echo $clientName; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="client_pic" class="form-label">Contact Info</label>
                        <input type="text" class="form-control" id="client_pic" name="client_pic" value="<?php echo $clientPic; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="client_email" class="form-label">Supplier Address</label>
                        <input type="text" class="form-control" id="client_email" name="client_email" value="<?php echo $clientEmail; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="client_contact" class="form-label">Supplier Address</label>
                        <input type="text" class="form-control" id="client_contact" name="client_contact" value="<?php echo $clientContact; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="client_address" class="form-label">Supplier Address</label>
                        <input type="text" class="form-control" id="client_address" name="client_address" value="<?php echo $clientAddress; ?>" readonly>
                    </div>


                    <!-- Add more fields as needed -->

                    <button class="button" type="submit" class="btn btn-primary" name="submitEditClients">Update Clients</button>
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