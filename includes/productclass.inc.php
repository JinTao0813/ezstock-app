<?php
class ProductClass extends dbconn
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getProductIDs()
    {
        $productIDs = array();

        // Replace 'products' with your actual product table name
        $sql = "SELECT product_id FROM products";
        $result = $this->conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $productIDs[] = $row['product_id'];
            }
        }

        return $productIDs;
    }
    public function getProductName($productID)
    {
        $sql = "SELECT product_name FROM products WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $productID);

        if ($stmt->execute()) {
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                return $row['product_name'];
            }
        }

        // Return an empty string or handle the case where the product name is not found
        return '';
    }
}
?>
