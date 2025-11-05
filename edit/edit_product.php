<?php

session_start();

include "../classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();
                // Define variables with default values
                $productID = $productName = $description = $unit = $unitPrice = $quantity = $categoryID = $status = '';

                // Check if URL parameters are set
                if (isset($_GET['product_id'], $_GET['product_name'], $_GET['description'], $_GET['unit'], $_GET['unit_price'], $_GET['quantity'], $_GET['category_id'], $_GET['status'])) {
                    // Assign values from URL parameters to variables
                    $productID = $_GET['product_id'];
                    $productName = $_GET['product_name'];
                    $description = $_GET['description'];
                    $unit = $_GET['unit'];
                    $unitPrice = $_GET['unit_price'];
                    $quantity = $_GET['quantity'];
                    $categoryID = $_GET['category_id'];
                    $status = $_GET['status'];
                }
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
                <h4>Edit Order</h4>
            </div>
            <div class="card-body">
                <form action="../includes/productupdate.inc.php" method="POST">


                    <!-- Product ID -->
                    <div class="mb-3">
                        <label for="editProductID" class="form-label">Product ID</label>
                        <input type="text" class="form-control" id="editProductID" name="editProductID" value="<?php echo $productID; ?>" readonly>
                    </div>
                    <!-- Product Name -->
                    <div class="mb-3">
                        <label for="editProductName" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="editProductName" name="editProductName" value="<?php echo $productName; ?>" readonly>
                    </div>
                    <!-- Description -->
                    <div class="mb-3">
                        <label for="editDescription" class="form-label">Description</label>
                        <input type="text" class="form-control" id="editDescription" name="editDescription" value="<?php echo $description; ?>" required>
                    </div>
                    <!-- Unit -->
                    <div class="mb-3">
                        <label for="editUnit" class="form-label">Unit</label>
                        <input type="text" class="form-control" id="editUnit" name="editUnit" value="<?php echo $unit; ?>" readonly>
                    </div>
                    <!-- Unit Price -->
                    <div class="mb-3">
                        <label for="editUnitPrice" class="form-label">Unit Price</label>
                        <input type="text" class="form-control" id="editUnitPrice" name="editUnitPrice" value="<?php echo $unitPrice; ?>" readonly>
                    </div>
                    <!-- Quantity -->
                    <div class="mb-3">
                        <label for="editQuantityInStock" class="form-label">Quantity in Stock</label>
                        <input type="number" class="form-control" id="editQuantityInStock" name="editQuantityInStock" value="<?php echo $quantity; ?>" required>
                    </div>
                    <!-- Category ID -->
                    <div class="mb-3">
                        <label for="editCategoryID" class="form-label">Category ID</label>
                        <input type="text" class="form-control" id="editCategoryID" name="editCategoryID" value="<?php echo $categoryID; ?>" readonly>
                    </div>
                    <!-- Status -->
                    <div class="mb-3">
                        <label for="editStatus" class="form-label">Status</label>
                        <select class="form-select" id="editStatus" name="editStatus" required>
                            <option value="active" <?php echo ($status === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($status === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <!-- Add more fields as needed -->

                    <button class="button" type="submit" class="btn btn-primary" name="submitEditProduct">Update Order</button>
                    <button class="button" type="submit" class="btn btn-primary" name="submitEditProduct">Back</button>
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