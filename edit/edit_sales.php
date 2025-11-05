<?php

session_start();

include "../classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

// Retrieve values from URL parameters
$saleId = isset($_GET['sale_id']) ? $_GET['sale_id'] : '';
$productId = isset($_GET['product_id']) ? $_GET['product_id'] : '';
$quantitySold = isset($_GET['quantity_sold']) ? $_GET['quantity_sold'] : '';
$saleDate = isset($_GET['sale_date']) ? $_GET['sale_date'] : '';
$clientId = isset($_GET['client_id']) ? $_GET['client_id'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$unitPrice = isset($_GET['unit_price']) ? $_GET['unit_price'] : '';
$salesAmount = isset($_GET['sales_amount']) ? $_GET['sales_amount'] : '';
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
                <form action="../includes/sales.inc.php" method="POST">


                    <div class="mb-3">
                        <label for="editSaleID" class="form-label">Sale ID</label>
                        <input type="text" class="form-control" name="editSaleID" value="<?php echo $saleId; ?>" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editProductID" class="form-label">Product ID</label>
                        <input type="text" class="form-control" name="editProductID" value="<?php echo $productId; ?>" readonly>                 
                       </div>

                    <div class="mb-3">
    <label for="editQuantity" class="form-label">Quantity Purchased</label>
    <input type="number" class="form-control" name="editQuantity" value="<?php echo $quantitySold; ?>" required>
</div>
<div class="mb-3">
                        <label for="editSaleDate" class="form-label">Sale Date</label>
                        <input type="date" class="form-control" name="editSaleDate" value="<?php echo $saleDate; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="editClientID" class="form-label">Client ID</label>
                        <input type="text" class="form-control" name="editClientID" value="<?php echo $clientId; ?>" readonly>
                    </div>

                    <div class="mb-3">
    <label for="editStatus" class="form-label">Status</label>
    <select class="form-select" id="editStatus" name="editStatus" required>
        <option value="pending" <?php echo ($status === 'pending') ? 'selected' : ''; ?>>Pending</option>
        <option value="sold" <?php echo ($status === 'sold') ? 'selected' : ''; ?>>Sold</option>
    </select>
</div>

<div class="mb-3">
    <label for="editUnitPrice" class="form-label">Unit Price</label>
    <input type="text" class="form-control" id="editUnitPrice" name="editUnitPrice" value="<?php echo $unitPrice; ?>" readonly>
</div>

<div class="mb-3">
    <label for="editSalesAmount" class="form-label">Sales Amount</label>
    <input type="text" class="form-control" id="editSalesAmount" name="editSalesAmount" value="<?php echo $salesAmount; ?>" readonly>
</div>



                    <!-- Add more fields as needed -->

                    <button class="button" type="submit" class="btn btn-primary" name="submitEditSale">Update Sale</button>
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