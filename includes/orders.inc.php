<?php
// Include your database connection file here

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Check if the form is submitted for deletion
    if (isset($_POST['delete'])) {
        // Retrieve purchase_id for deletion
        $purchaseID = $_POST["delete_purchase_id"];

        // Include the necessary class files
        require_once "../classes/dbconn.classes.php";
        require_once "../classes/orderupdater.classes.php";

        // Instantiate PurchaseOrderClass and pass the database connection
        $updater = new OrderUpdater();

        // Prepare parameters
        $parameters = [
            'purchase_id' => $purchaseID,
        ];

        // Delete the purchase order
        $resultMessage = $updater->deleteOrder($parameters);

        // Handle the result message appropriately, for example, display it to the user.
        if ($resultMessage === "Purchase order deleted successfully") {
            // Success message handling
            echo "<script>
        alert('Purchase order deleted successfully');
        window.location.href = '../order.php';
        </script>";
        } else {
            // Error message handling
            echo "Operation failed: " . $resultMessage;
        }

        // Stop further execution as we have handled the delete case
        exit();
    }

    // Retrieve form data
    $purchaseOrderNumber = $_POST["purchase_order_number"];
    $productID = $_POST["product_id"];
    $quantityPurchased = $_POST["quantity_purchased"];
    $purchaseDate = date('Y-m-d', strtotime($_POST['purchase_date']));
    $supplierID = $_POST["supplier_id"];
    $status = $_POST["status"];

    // ... (retrieve other form data)

    // Include the necessary class files
    require_once "../classes/dbconn.classes.php";
    require_once "../classes/orderupdater.classes.php";

    // Instantiate PurchaseOrderClass and pass the database connection
    $updater = new OrderUpdater();

    // Prepare parameters
    $parameters = [
        'purchase_order_number' => $purchaseOrderNumber,
        'product_id' => $productID,
        'quantity_purchased' => $quantityPurchased,
        'purchase_date' => $purchaseDate,
        'supplier_id' => $supplierID,
        'status' => $status
        // ... (add other parameters)
    ];

    if (isset($_POST['submitEditOrder'])) {
        // Update the purchase order
        $resultMessage = $updater->updateOrder($parameters);
    } elseif (isset($_POST['submit'])) {
        // Insert a new purchase order
        $resultMessage = $updater->addOrder($parameters);
    } else {
        // Handle other cases or provide an error message
        $resultMessage = "Invalid form submission.";
    }

    // Handle the result message appropriately, for example, display it to the user.
    if ($resultMessage === "Purchase order inserted successfully" || $resultMessage === "Purchase order updated successfully") {
        // Success message handling
        echo "<script>
        alert('Purchase order updated successfully');
        window.location.href = '../order.php';
        </script>";    } else {
        // Error message handling
        echo "<script>
        alert('Purchase order updated successfully');
        window.location.href = '../edit/edit_order.php';
        </script>";    }
}
?>
