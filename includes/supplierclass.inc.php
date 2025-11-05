<?php
class SupplierClass extends dbconn
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getSupplierIDs()
    {
        $supplierIDs = array();

        // Replace 'suppliers' with your actual supplier table name
        $sql = "SELECT supplier_id FROM suppliers";
        $result = $this->conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $supplierIDs[] = $row['supplier_id'];
            }
        }

        return $supplierIDs;
    }

    public function getSupplierName($supplierID)
    {
        $sql = "SELECT supplier_name FROM suppliers WHERE supplier_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $supplierID);

        if ($stmt->execute()) {
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                return $row['supplier_name'];
            }
        }

        // Return an empty string or handle the case where the supplier name is not found
        return '';
    }

    // New method to get products by category
    public function getProductsByCategory($categoryID)
    {
        $products = array();

        // Replace 'products' with your actual product table name
        $sql = "SELECT product_id, product_name FROM products WHERE category_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $categoryID);

        if ($stmt->execute()) {
            $result = $stmt->get_result();

            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }

        return $products;
    }
}
?>
