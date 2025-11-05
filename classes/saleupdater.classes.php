<?php

class SaleUpdater extends dbconn
{
    private $conn;

    public function __construct()
    {
        // Create a new instance of the dbconn class and assign it to the $conn property
        $dbconn = new dbconn();
        $this->conn = $dbconn->connect();
    }

    public function addSale($params)
    {
        $productID = $params['product_id'];
        $quantitySold = $params['quantity_sold'];
        $saleDate = $params['sale_date'];
        $clientID = $params['client_id'];
        $status = $params['status'];
    
        // Check if the user exists
        $userCheckSql = "SELECT * FROM clients WHERE client_id = ?";
        $userCheckStmt = $this->conn->prepare($userCheckSql);
        $userCheckStmt->bind_param('i', $clientID);
    
        if ($userCheckStmt->execute()) {
            $userCheckResult = $userCheckStmt->get_result();
    
            if ($userCheckResult->num_rows > 0) {
                // User exists, proceed with the sale insertion
    
                // Fetch unit_price from products table based on product_id
                $unitPriceSql = "SELECT unit_price FROM products WHERE product_id = ?";
                $unitPriceStmt = $this->conn->prepare($unitPriceSql);
                $unitPriceStmt->bind_param('i', $productID);
    
                if ($unitPriceStmt->execute()) {
                    $unitPriceResult = $unitPriceStmt->get_result();
                    $unitPriceRow = $unitPriceResult->fetch_assoc();
                    $unitPrice = $unitPriceRow['unit_price'];
    
                    // Calculate sales_amount
                    $salesAmount = $quantitySold * $unitPrice;
                    echo "Sale Date: " . $saleDate;
    
                    // Insert the purchase order with unit_price and expenses_amount
                    $sql = "INSERT INTO sales (product_id, quantity_sold, sale_date, client_id, status, unit_price, sales_amount) VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $this->conn->prepare($sql);
    
                    if ($stmt) {
                        // Adjust the type definition string and parameters according to your database schema
                        $stmt->bind_param('sissssd', $productID, $quantitySold, $saleDate, $clientID, $status, $unitPrice, $salesAmount);
    
                        if ($stmt->execute()) {
                            // Update product quantity in products table
                            if ($status === 'sold') {
                                $updateQuantitySql = "UPDATE products SET quantity = quantity - ? WHERE product_id = ?";
                                $updateQuantityStmt = $this->conn->prepare($updateQuantitySql);
                                $updateQuantityStmt->bind_param('ii', $quantitySold, $productID);
    
                                if ($updateQuantityStmt->execute()) {
                                    return "Sales order inserted successfully";
                                } else {
                                    echo "Error updating product quantity: " . $updateQuantityStmt->error;
                                    return "Sale order insertion failed";
                                }
                            }
    
                            return "Sales order inserted successfully";
                        } else {
                            // Add this line to see the error message:
                            echo "Error: " . $stmt->error;
                            return "Sales order insertion failed";
                        }
                    } else {
                        return "Statement preparation failed";
                    }
                } else {
                    echo "Error fetching unit_price: " . $unitPriceStmt->error;
                    return "Sale order insertion failed";
                }
            } else {
                echo "Error: User with ID $clientID does not exist.";
                return "Sale order insertion failed";
            }
        } else {
            echo "Error checking user existence: " . $userCheckStmt->error;
            return "Sale order insertion failed";
        }
    }

    public function updateSale($params)
    {
        $saleID = $params['sale_id'];
        $quantitySold = $params['quantity_sold'];
        $saleDate = $params['sale_date'];
        $clientID = $params['client_id'];
        $status = $params['status'];
    
        // Check if the user exists
        $userCheckSql = "SELECT * FROM clients WHERE client_id = ?";
        $userCheckStmt = $this->conn->prepare($userCheckSql);
        $userCheckStmt->bind_param('i', $clientID);
    
        if ($userCheckStmt->execute()) {
            $userCheckResult = $userCheckStmt->get_result();
    
            if ($userCheckResult->num_rows > 0) {
                // User exists, proceed with the sale update
    
                // Update the sale record
                $sql = "UPDATE sales SET quantity_sold = ?, sale_date = ?, client_id = ?, status = ? WHERE sale_id = ?";
                $stmt = $this->conn->prepare($sql);
    
                if ($stmt) {
                    $stmt->bind_param('isssi', $quantitySold, $saleDate, $clientID, $status, $saleID);
    
                    if ($stmt->execute()) {
                        // Check if the status is changed to 'sold' and update product quantity
                        if ($status === 'sold') {
                            // Fetch product_id from the sale record
                            $productIdSql = "SELECT product_id FROM sales WHERE sale_id = ?";
                            $productIdStmt = $this->conn->prepare($productIdSql);
                            $productIdStmt->bind_param('i', $saleID);
    
                            if ($productIdStmt->execute()) {
                                $productIdResult = $productIdStmt->get_result();
                                $productIdRow = $productIdResult->fetch_assoc();
                                $productId = $productIdRow['product_id'];
    
                                // Deduct quantity from products table
                                $updateQuantitySql = "UPDATE products SET quantity = quantity - ? WHERE product_id = ?";
                                $updateQuantityStmt = $this->conn->prepare($updateQuantitySql);
                                $updateQuantityStmt->bind_param('ii', $quantitySold, $productId);
    
                                if ($updateQuantityStmt->execute()) {
                                    return "Sales order updated successfully, and stock deducted from products table";
                                } else {
                                    echo "Error updating product quantity: " . $updateQuantityStmt->error;
                                    return "Sale order update failed";
                                }
                            } else {
                                echo "Error fetching product ID: " . $productIdStmt->error;
                                return "Sale order update failed";
                            }
                        }
    
                        return "Sales order updated successfully";
                    } else {
                        echo "Error updating sale record: " . $stmt->error;
                        return "Sale order update failed";
                    }
                } else {
                    return "Statement preparation failed";
                }
            } else {
                echo "Error: User with ID $clientID does not exist.";
                return "Sale order update failed";
            }
        } else {
            echo "Error checking user existence: " . $userCheckStmt->error;
            return "Sale order update failed";
        }
    }

    public function deleteSale($params)
{
    $saleID = $params['sale_id'];

    // Delete the sale record
    $deleteSaleSql = "DELETE FROM sales WHERE sale_id = ?";
    $deleteSaleStmt = $this->conn->prepare($deleteSaleSql);

    if ($deleteSaleStmt) {
        $deleteSaleStmt->bind_param('i', $saleID);

        if ($deleteSaleStmt->execute()) {
            return "Sale order deleted successfully";
        } else {
            echo "Error deleting sale record: " . $deleteSaleStmt->error;
            return "Sale order deletion failed";
        }
    } else {
        return "Statement preparation failed";
    }
}

    
}
    
?>
