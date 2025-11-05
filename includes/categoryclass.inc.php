<?php

class CategoryClass extends dbconn
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getCategories()
    {
        $categories = array();

        // Replace this with actual database query to fetch category data
        $sql = "SELECT category_id, category_name FROM categories";
        $result = $this->conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $categories[] = array(
                    'category_id' => $row['category_id'],
                    'category_name' => $row['category_name']
                );
            }
        }

        return $categories;
    }
}

?>
