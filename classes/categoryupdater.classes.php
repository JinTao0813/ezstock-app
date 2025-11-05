<?php

class CategoryUpdater extends dbconn {
    private $conn;

    public function __construct() {
        // Create a new instance of the dbconn class and assign it to the $conn property
        $dbconn = new dbconn();
        $this->conn = $dbconn->connect();
    }

    public function updateCategory($params) {
        $category_id = $params['category_id'];
        $category_name = $params['category_name'];
        $status = $params['status'];

        $sql = "UPDATE categories SET category_name = ?, status = ? WHERE category_id = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('ssi', $category_name, $status, $category_id);

            if ($stmt->execute()) {
                return "Category updated successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Category update failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }

    public function addCategory($params) {
        $category_id = $params['category_id'];
        $category_name = $params['category_name'];
        $status = $params['status'];

        $sql = "INSERT INTO categories (category_id, category_name, status) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('iss', $category_id, $category_name, $status);

            if ($stmt->execute()) {
                return "Category added successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Category addition failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }

    public function deleteCategory($params) {
        $category_id = $params['category_id'];

        $sql = "DELETE FROM categories WHERE category_id = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('i', $category_id);

            if ($stmt->execute()) {
                return "Category deleted successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "Category deletion failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }
}

?>
