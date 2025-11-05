<?php

class SupplierUpdater extends dbconn {
    private $conn;

    public function __construct() {
        // Create a new instance of the dbconn class and assign it to the $conn property
        $dbconn = new dbconn();
        $this->conn = $dbconn->connect();
    }

    public function updateSupplier($params) {
        $supplier_id = $params['supplier_id'];
        $supplier_name = $params['supplier_name'];
        $contact_info = $params['contact_info'];
        $status = $params['status'];
        $supplier_address = $params['supplier_address'];

        $sql = "UPDATE suppliers SET supplier_name = ?, contact_info = ?, status = ?, supplier_address = ? WHERE supplier_id = ?";
        $stmt = $this->conn->prepare($sql);
    
        if ($stmt) {
            $stmt->bind_param('ssssi', $supplier_name, $contact_info, $status, $supplier_address, $supplier_id);
    
            if ($stmt->execute()) {
                return "Supplier updated successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Supplier update failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }

    public function addSupplier($params) {
        $supplier_name = $params['supplier_name'];
        $contact_info = $params['contact_info'];
        $status = $params['status'];
        $supplier_address = $params['supplier_address'];

        $sql = "INSERT INTO suppliers (supplier_name, contact_info, status, supplier_address) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('ssss', $supplier_name, $contact_info, $status, $supplier_address);

            if ($stmt->execute()) {
                return "Supplier added successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Supplier addition failed";
            }
        } else {
            return "Statement preparation failed";
        }

        
    }

    public function deleteSupplier($supplierId) {
        $sql = "DELETE FROM suppliers WHERE supplier_id = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('i', $supplierId);

            if ($stmt->execute()) {
                return "Supplier deleted successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Supplier deletion failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }
}

?>
