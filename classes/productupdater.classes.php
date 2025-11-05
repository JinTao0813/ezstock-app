<?php

class ProductUpdater extends dbconn {
    private $conn;

    public function __construct() {
        // Create a new instance of the dbconn class and assign it to the $conn property
        $dbconn = new dbconn();
        $this->conn = $dbconn->connect();
    }

    public function updateProduct($params) {
        $product_id = $params['product_id'];
        $product_name = $params['product_name'];
        $description = $params['description'];
        $unit = $params['unit'];
        $unit_price = $params['unit_price'];
        $quantity = $params['quantity'];
        $category_id = $params['category_id'];

        $sql = "UPDATE products SET product_name = ?, description = ?, unit = ?, unit_price = ?, quantity = ?, category_id = ? WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
    
        if ($stmt) {
            $stmt->bind_param('ssssssi', $product_name, $description, $unit, $unit_price, $quantity, $category_id, $product_id);
    
            if ($stmt->execute()) {
                return "Product updated successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Product update failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }

    public function addProduct($params) {
        $product_name = $params['product_name'];
        $description = $params['description'];
        $unit = $params['unit'];
        $unit_price = $params['unit_price'];
        $quantity = $params['quantity'];
        $category_id = $params['category_id'];

        $sql = "INSERT INTO products (product_name, description, unit, unit_price, quantity, category_id) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
    
        if ($stmt) {
            $stmt->bind_param('sssssi', $product_name, $description, $unit, $unit_price, $quantity, $category_id);
    
            if ($stmt->execute()) {
                return "Product added successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Product addition failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }

    public function deleteProduct($params) {
        $product_id = $params['product_id'];

        $sql = "DELETE FROM products WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('i', $product_id);

            if ($stmt->execute()) {
                return "Product deleted successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Product deletion failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }
}

?>
