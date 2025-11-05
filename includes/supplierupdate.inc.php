<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Include the necessary class files
    require_once "../classes/dbconn.classes.php";
    require_once "../classes/supplierupdater.classes.php";

    // Instantiate SupplierUpdater class and pass the database connection
    $supplierUpdater = new SupplierUpdater();

    // Check if the form is for editing an existing supplier
    if (isset($_POST['submitEditSupplier'])) {
        // Check if supplier_id is set in the submitted data
        if (isset($_POST['editSupplierId'])) {
            $supplierId = $_POST['editSupplierId'];

            // Running the updateSupplier method and capture the result message
            $parameters = [
                'supplier_id' => $supplierId,
                'supplier_name' => $_POST['editSupplierName'],
                'contact_info' => $_POST['editContactInfo'],
                'status' => $_POST['editStatus'],
                'supplier_address' => $_POST['editSupplierAddress']
                // Add other fields as needed
            ];

            $resultMessage = $supplierUpdater->updateSupplier($parameters);

            // Check if the update was successful
            if ($resultMessage === "Supplier updated successfully") {
                // Redirect to supplier.php
                header("Location: ../supplier.php?error=none");
                exit();
            } else {
                // Output the result message
                echo $resultMessage;
            }
        }
    } elseif (isset($_POST['submit'])) { // Check if the form is for adding a new supplier
        // Running the addSupplier method and capture the result message
        $parameters = [
            'supplier_name' => $_POST['supplier_name'],
            'contact_info' => $_POST['contact_info'],
            'status' => $_POST['status'],
            'supplier_address' => $_POST['supplier_address']
            // Add other fields as needed
        ];

        $resultMessage = $supplierUpdater->addSupplier($parameters);

        // Check if the addition was successful
        if ($resultMessage === "Supplier added successfully") {
            // Redirect to supplier.php or any other page as needed
            header("Location: ../supplier.php?error=none");
            exit();
        } else {
            // Output the result message
            echo $resultMessage;
        }
    } elseif (isset($_POST['delete'])) { // Check if the form is for deleting a single supplier
        // Check if delete_supplier_id is set in the submitted data
        if (isset($_POST['delete_supplier_id'])) {
            $supplierId = $_POST['delete_supplier_id'];

            // Running the deleteSupplier method and capture the result message
            $resultMessage = $supplierUpdater->deleteSupplier($supplierId);

            // Handle the result message as needed
            if ($resultMessage === "Supplier deleted successfully") {
                // Redirect to supplier.php or any other page as needed
                header("Location: ../supplier.php?error=none");
                exit();
            } else {
                // Output the result message
                echo $resultMessage;
            }
        }
    }
} else {
    // Redirect to an error page or handle the situation as needed
    header("Location: ../error.php");
    exit();
}
?>
