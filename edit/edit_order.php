<?php
session_start();

include "../classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

// Declare variables and initialize them with the values from $_GET
$purchaseOrderNumber = isset($_GET['purchase_order_number']) ? $_GET['purchase_order_number'] : '';
$productID = isset($_GET['product_id']) ? $_GET['product_id'] : '';
$quantityPurchased = isset($_GET['quantity_purchased']) ? $_GET['quantity_purchased'] : '';
$purchaseDate = isset($_GET['purchase_date']) ? $_GET['purchase_date'] : '';
$supplierID = isset($_GET['supplier_id']) ? $_GET['supplier_id'] : '';
$supplierName = isset($_GET['supplier_name']) ? $_GET['supplier_name'] : '';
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
  <link rel="stylesheet" href="../invoice.css">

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
        <form action="../includes/orders.inc.php" method="POST">
          <input type="hidden" name="editPurchaseId" value="<?php echo isset($_GET['purchase_id']) ? $_GET['purchase_id'] : ''; ?>">


          <div class="mb-3">
                        <label for="purchase_order_number" class="form-label">PO Number</label>
                        <input type="text" class="form-control" id="purchase_order_number" name="purchase_order_number" value="<?php echo $purchaseOrderNumber; ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="product_id" class="form-label">Product ID</label>
                        <input type="text" class="form-control" id="product_id" name="product_id" value="<?php echo $productID; ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="quantity_purchased" class="form-label">Quantity Purchased</label>
                        <input type="number" class="form-control" id="quantity_purchased" name="quantity_purchased" value="<?php echo $quantityPurchased; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="purchase_date" class="form-label">Purchase Date</label>
                        <input type="date" class="form-control" id="purchase_date" name="purchase_date" value="<?php echo $purchaseDate; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="supplier_id" class="form-label">Supplier ID</label>
                        <input type="text" class="form-control" id="supplier_id" name="supplier_id" value="<?php echo $supplierID; ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="editSupplierName" class="form-label">Supplier Name</label>
                        <input type="text" class="form-control" id="editSupplierName" name="editSupplierName" value="<?php echo $supplierName; ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="editSupplierAddress" class="form-label">Supplier Address</label>
                        <input type="text" class="form-control" id="editSupplierAddress" name="editSupplierAddress" value="<?php echo $supplierAddress; ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="pending" <?php echo ($status === 'pending') ? 'selected' : ''; ?>>Pending</option>
                            <option value="delivered" <?php echo ($status === 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                        </select>
                    </div>

          <!-- Add more fields as needed -->

          <button class="button" type="submit" class="btn btn-primary" name="submitEditOrder">Update Order</button>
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