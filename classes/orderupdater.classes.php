<?php

class OrderUpdater extends dbconn
{
    private $conn;

    public function __construct()
    {
        // Create a new instance of the dbconn class and assign it to the $conn property
        $dbconn = new dbconn();
        $this->conn = $dbconn->connect();
    }

    public function addOrder($params)
    {
        $purchaseOrderNumber = $params['purchase_order_number'];
        $productID = $params['product_id'];
        $quantityPurchased = $params['quantity_purchased'];
        $purchaseDate = $params['purchase_date'];
        $supplierID = $params['supplier_id'];
        $status = $params['status'];
    
        // Fetch unit_price from products table based on product_id
        $unitPriceSql = "SELECT unit_price, quantity FROM products WHERE product_id = ?";
        $unitPriceStmt = $this->conn->prepare($unitPriceSql);
        $unitPriceStmt->bind_param('i', $productID);
    
        if ($unitPriceStmt->execute()) {
            $unitPriceResult = $unitPriceStmt->get_result();
            $unitPriceRow = $unitPriceResult->fetch_assoc();
            $unitPrice = $unitPriceRow['unit_price'];
    
            // Calculate expenses_amount
            $expensesAmount = $quantityPurchased * $unitPrice;
    
            // Insert the purchase order with unit_price and expenses_amount
            $sql = "INSERT INTO purchaseorders (purchase_order_number, product_id, quantity_purchased, purchase_date, supplier_id, status, unit_price, expenses_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
    
            if ($stmt) {
                // Adjust the type definition string and parameters according to your database schema
                $stmt->bind_param('siisssdd', $purchaseOrderNumber, $productID, $quantityPurchased, $purchaseDate, $supplierID, $status, $unitPrice, $expensesAmount);
    
                if ($stmt->execute()) {
                    // If status is 'delivered,' update quantity in the products table
                    if ($status === 'delivered') {
                        $newQuantityInStock = $unitPriceRow['quantity'] + $quantityPurchased;
                        $this->updateProductQuantity($productID, $newQuantityInStock);
                    }
    
                    return "Purchase order inserted successfully";
                } else {
                    // Add this line to see the error message:
                    echo "Error: " . $stmt->error;
                    return "Purchase order insertion failed";
                }
            } else {
                return "Statement preparation failed";
            }
        } else {
            echo "Error fetching unit_price and quantity: " . $unitPriceStmt->error;
            return "Purchase order insertion failed";
        }
    }
    
    // Helper method to update quantity in the products table
    private function updateProductQuantity($productID, $newQuantity)
    {
        $updateQuantitySql = "UPDATE products SET quantity = ? WHERE product_id = ?";
        $updateQuantityStmt = $this->conn->prepare($updateQuantitySql);
        $updateQuantityStmt->bind_param('ii', $newQuantity, $productID);
    
        if ($updateQuantityStmt->execute()) {
            return true;
        } else {
            echo "Error updating quantity in stock: " . $updateQuantityStmt->error;
            return false;
        }
    }
    

    public function updateOrder($params)
    {
        $purchaseOrderNumber = $params['purchase_order_number'];
        $quantityPurchased = $params['quantity_purchased'];
        $purchaseDate = $params['purchase_date'];
        $supplierID = $params['supplier_id'];
        $status = $params['status'];
    
        // Fetch unit_price from products table based on product_id
        $unitPriceSql = "SELECT unit_price, quantity FROM products WHERE product_id = ?";
        $unitPriceStmt = $this->conn->prepare($unitPriceSql);
        $unitPriceStmt->bind_param('i', $params['product_id']); // Added missing product_id parameter
    
        if ($unitPriceStmt->execute()) {
            $unitPriceResult = $unitPriceStmt->get_result();
            $unitPriceRow = $unitPriceResult->fetch_assoc();
            $unitPrice = $unitPriceRow['unit_price'];
    
            // Calculate expenses_amount
            $expensesAmount = $quantityPurchased * $unitPrice;
    
            // Update the purchase order in the purchaseorders table
            $updateOrderSql = "UPDATE purchaseorders SET quantity_purchased = ?, purchase_date = ?, supplier_id = ?, status = ? WHERE purchase_order_number = ?";
            $updateOrderStmt = $this->conn->prepare($updateOrderSql);
    
            if ($updateOrderStmt) {
                // Adjust the type definition string and parameters according to your database schema
                $updateOrderStmt->bind_param('issss', $quantityPurchased, $purchaseDate, $supplierID, $status, $purchaseOrderNumber);
    
                if ($updateOrderStmt->execute()) {
                    // If status is changed to 'delivered,' update quantity in the products table
                    if ($status === 'delivered') {
                        $newQuantityInStock = $unitPriceRow['quantity'] + $quantityPurchased;
                        $this->updateProductQuantity($params['product_id'], $newQuantityInStock);
                    }
    
                    return "Purchase order updated successfully";
                } else {
                    // Add this line to see the error message:
                    echo "Error: " . $updateOrderStmt->error;
                    return "Purchase order update failed";
                }
            } else {
                return "Statement preparation failed for purchase order update";
            }
        } else {
            echo "Error fetching unit_price and quantity: " . $unitPriceStmt->error;
            return "Purchase order update failed";
        }
    }
    public function deleteOrder($params)
    {
        $purchaseID = $params['purchase_id'];

        // Delete the order record
        $deleteOrderSql = "DELETE FROM purchaseorders WHERE purchase_id = ?";
        $deleteOrderStmt = $this->conn->prepare($deleteOrderSql);

        if ($deleteOrderStmt) {
            $deleteOrderStmt->bind_param('s', $purchaseID);

            if ($deleteOrderStmt->execute()) {
                return "Purchase order deleted successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $deleteOrderStmt->error;
                return "Purchase order deletion failed";
            }
        } else {
            return "Statement preparation failed for purchase order deletion";
        }
    }
    
}

?>
