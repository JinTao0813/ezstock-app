<?php
// Include your database connection file here
include "../classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

// Your SQL query to retrieve sales and expenses data
$sql = "SELECT
            COALESCE(SUM(s.sales_amount), 0) AS salesAmount,
            COALESCE(SUM(po.expenses_amount), 0) AS expensesAmount
        FROM
            sales s
        LEFT JOIN
            purchaseorders po ON s.product_id = po.product_id";

$result = $conn->query($sql);

// Check if the query was successful
if ($result) {
    $data = $result->fetch_assoc();

    // Convert the data to JSON format and send it to the client
    header('Content-Type: application/json');
    echo json_encode($data);
} else {
    // Handle the error, for example, return an error response to the client
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['error' => 'Failed to fetch data from the database']);
}

// Close the database connection
$conn->close();
?>
