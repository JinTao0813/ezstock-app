<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Include the necessary class files
    require_once "../classes/dbconn.classes.php";
    require_once "../classes/clientsupdater.classes.php";

    // Instantiate ClientsUpdater class and pass the database connection
    $clientUpdater = new ClientsUpdater();

    // Check if the form is for editing existing client or adding a new client
    if (isset($_POST['submitEditClients'])) {
        // Check if client_id is set in the submitted data
        if (isset($_POST['client_id'])) {
            $clientId = $_POST['client_id'];

            // Running the updateClients method and capture the result message
            $parameters = [
                'client_id' => $clientId,
                'client_name' => $_POST['client_name'],
                'client_pic' => $_POST['client_pic'],
                'client_email' => $_POST['client_email'],
                'client_contact' => $_POST['client_contact'],
                'client_address' => $_POST['client_address']
                // Add other fields as needed
            ];

            $resultMessage = $clientUpdater->updateClients($parameters);

            // Check if the update was successful
            if ($resultMessage === "Clients updated successfully") {
                // Redirect to clients.php
                header("Location: ../clients.php?error=none");
                exit();
            } else {
                // Output the result message
                echo $resultMessage;
            }
        }
    } elseif (isset($_POST['submit'])) {
        // Running the addClients method and capture the result message
        $parameters = [
            'client_name' => $_POST['client_name'],
            'client_pic' => $_POST['client_pic'],
            'client_email' => $_POST['client_email'],
            'client_contact' => $_POST['client_contact'],
            'client_address' => $_POST['client_address']
            // Add other fields as needed
        ];

        $resultMessage = $clientUpdater->addClients($parameters);

        // Check if the addition was successful
        if ($resultMessage === "Clients added successfully") {
            // Redirect to clients.php or wherever appropriate
            header("Location: ../clients.php?error=none");
            exit();
        } else {
            // Output the result message
            echo $resultMessage;
        }
    } elseif (isset($_POST['delete'])){
// Check if delete_supplier_id is set in the submitted data
if (isset($_POST['delete_client_id'])) {
    $clientId = $_POST['delete_client_id'];

    // Running the deleteSupplier method and capture the result message
    $resultMessage = $clientUpdater->deleteClients($clientId);

    // Handle the result message as needed
    if ($resultMessage === "Client deleted successfully") {
        // Redirect to supplier.php or any other page as needed
        header("Location: ../clients.php?error=none");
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
