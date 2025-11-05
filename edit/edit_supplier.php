<?php

session_start();

include "../classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

// Retrieve values from URL parameters
$supplierId = isset($_GET['supplier_id']) ? $_GET['supplier_id'] : '';
$supplierName = isset($_GET['supplier_name']) ? $_GET['supplier_name'] : '';
$contactInfo = isset($_GET['contact_info']) ? $_GET['contact_info'] : '';
$supplierAddress = isset($_GET['supplier_address']) ? $_GET['supplier_address'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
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
                <form action="../includes/supplierupdate.inc.php" method="POST">


                <div class="mb-3">
                        <label for="editSupplierId" class="form-label">Supplier ID</label>
                        <input type="text" class="form-control" id="editSupplierId" name="editSupplierId" value="<?php echo $supplierId; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editSupplierName" class="form-label">Supplier Name</label>
                        <input type="text" class="form-control" id="editSupplierName" name="editSupplierName" value="<?php echo $supplierName; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editContactInfo" class="form-label">Contact Info</label>
                        <input type="text" class="form-control" id="editContactInfo" name="editContactInfo" value="<?php echo $contactInfo; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editSupplierAddress" class="form-label">Supplier Address</label>
                        <input type="text" class="form-control" id="editSupplierAddress" name="editSupplierAddress" value="<?php echo $supplierAddress; ?>" readonly>
                    </div>
                    <div class="mb-3">
    <label for="editStatus" class="form-label">Status</label>
    <select class="form-select" id="editStatus" name="editStatus" required>
        <option value="active" <?php echo ($status === 'active') ? 'selected' : ''; ?>>Active</option>
        <option value="inactive" <?php echo ($status === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
    </select>
</div>

                    <!-- Add more fields as needed -->

                    <button class="button" type="submit" class="btn btn-primary" name="submitEditSupplier">Update Order</button>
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