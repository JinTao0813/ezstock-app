<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include necessary files and classes
include "classes/dbconn.classes.php";
include "includes/supplierclass.inc.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

// Instantiate the SupplierClass
$supplierClass = new SupplierClass($conn);

// Retrieve the selected supplier ID from the AJAX request
$selectedSupplierId = $_POST['supplier_id'] ?? null;

// Debugging output
echo "Received supplier_id: " . $selectedSupplierId;

if ($selectedSupplierId !== null) {
    // Fetch products for the selected supplier
    $products = $supplierClass->getProductsByCategory($selectedSupplierId);

    // Generate HTML options for the product dropdown
    $options = '';
    foreach ($products as $product) {
        $productName = $product['product_name'];
        $productId = $product['product_id'];
        $options .= "<option value=\"$productId\">$productId - $productName</option>";
    }

    // Return the options as the response
    echo $options;
} else {
    // Handle the case where no supplier ID is provided
    echo '<option value="">Select a supplier first</option>';
}

?>
