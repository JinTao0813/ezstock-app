<?php

class ClientsUpdater extends dbconn {
    private $conn;

    public function __construct() {
        // Create a new instance of the dbconn class and assign it to the $conn property
        $dbconn = new dbconn();
        $this->conn = $dbconn->connect();
    }

    public function updateClients($params) {
        $clientId = $params['client_id'];
        $clientName = $params['client_name'];
        $clientPic = $params['client_pic'];
        $clientEmail = $params['client_email'];
        $clientContact = $params['client_contact'];
        $clientAddress = $params['client_address'];

        $sql = "UPDATE clients SET client_name = ?, client_pic = ?, client_email = ?, client_contact = ?, client_address = ? WHERE client_id = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('sssssi', $clientName, $clientPic, $clientEmail, $clientContact, $clientAddress, $clientId);

            if ($stmt->execute()) {
                return "Clients updated successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Clients update failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }

    public function addClients($params) {
        $clientName = $params['client_name'];
        $clientPic = $params['client_pic'];
        $clientEmail = $params['client_email'];
        $clientContact = $params['client_contact'];
        $clientAddress = $params['client_address'];

        $sql = "INSERT INTO clients (client_name, client_pic, client_email, client_contact, client_address) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('sssss', $clientName, $clientPic, $clientEmail, $clientContact, $clientAddress);

            if ($stmt->execute()) {
                return "Clients added successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Clients addition failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }

    public function deleteClients($clientId) {
        $sql = "DELETE FROM clients WHERE client_id = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('i', $clientId);

            if ($stmt->execute()) {
                return "Clients deleted successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Clients deletion failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }
}

?>
