<?php
// Include your database connection file here
include "../classes/dbconn.classes.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check if it's a submission for editing, adding a sale, or deleting a sale
    if (isset($_POST["submitEditSale"])) {
        // Editing an existing sale
        $saleID = $_POST["editSaleID"];
        $productID = $_POST["editProductID"];
        $quantitySold = $_POST["editQuantity"];
        $saleDate = date('Y-m-d', strtotime($_POST['editSaleDate']));
        $clientID = $_POST["editClientID"];
        $status = $_POST["editStatus"];
        
        // Include the necessary class files
        require_once "../classes/dbconn.classes.php";
        require_once "../classes/saleupdater.classes.php";

        // Instantiate SaleUpdater class and pass the database connection
        $updater = new SaleUpdater();

        // Prepare parameters
        $parameters = [
            'sale_id' => $saleID,
            'product_id' => $productID,
            'quantity_sold' => $quantitySold,
            'sale_date' => $saleDate,
            'client_id' => $clientID,
            'status' => $status,
            // ... (add other parameters)
        ];

        // Call the updateSale method for editing
        $resultMessage = $updater->updateSale($parameters);
    } elseif (isset($_POST["delete"])) {
        // Deleting an existing sale
        $saleID = $_POST["delete_sale_id"];

        // Include the necessary class files
        require_once "../classes/dbconn.classes.php";
        require_once "../classes/saleupdater.classes.php";

        // Instantiate SaleUpdater class and pass the database connection
        $updater = new SaleUpdater();

        // Prepare parameters
        $parameters = [
            'sale_id' => $saleID,
        ];

        // Call the deleteSale method for deleting
        $resultMessage = $updater->deleteSale($parameters);
    } else {
        // Adding a new sale
        $productID = $_POST["product_id"];
        $quantitySold = $_POST["quantity_sold"];
        $saleDate = date('Y-m-d', strtotime($_POST['sale_date']));
        $clientID = $_POST["client_id"];
        $status = $_POST["status"];
        // ... (retrieve other form data for adding)

        // Include the necessary class files
        require_once "../classes/dbconn.classes.php";
        require_once "../classes/saleupdater.classes.php";

        // Instantiate SaleUpdater class and pass the database connection
        $updater = new SaleUpdater();

        // Prepare parameters
        $parameters = [
            'product_id' => $productID,
            'quantity_sold' => $quantitySold,
            'sale_date' => $saleDate,
            'client_id' => $clientID,
            'status' => $status,
            // ... (add other parameters)
        ];

        // Call the addSale method for adding
        $resultMessage = $updater->addSale($parameters);
    }

    // Handle the result message appropriately, for example, display it to the user.
    if ($resultMessage === "Sale order updated successfully" || $resultMessage === "Sale order added successfully" || $resultMessage === "Sale order deleted successfully") {
        // Success message handling
        echo $resultMessage;
    } else {
        // Error message handling
        echo "Sale order update/add/delete failed";
    }

    // Going back to the front page
    echo "<script>
    alert('Sales order updated successfully');
    window.location.href = '../order.php';
    </script>"; }
?>
