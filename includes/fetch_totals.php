<?php
// Include your database connection file here
include "../classes/dbconn.classes.php";

// Instantiate the dbconn class to establish a database connection
$dbConnection = new dbconn();
$conn = $dbConnection->connect();

// Query to fetch total sales
$sqlTotalSales = "SELECT SUM(sales_amount) AS totalSales FROM sales";
$resultTotalSales = mysqli_query($conn, $sqlTotalSales);
$rowTotalSales = mysqli_fetch_assoc($resultTotalSales);
$totalSales = $rowTotalSales['totalSales'];

// Query to fetch total expenses
$sqlTotalExpenses = "SELECT SUM(expenses_amount) AS totalExpenses FROM purchaseorders";
$resultTotalExpenses = mysqli_query($conn, $sqlTotalExpenses);
$rowTotalExpenses = mysqli_fetch_assoc($resultTotalExpenses);
$totalExpenses = $rowTotalExpenses['totalExpenses'];

// Calculate total income
$totalIncome = $totalSales - $totalExpenses;

// Return the data as JSON
echo json_encode([
    'totalSales' => $totalSales,
    'totalExpenses' => $totalExpenses,
    'totalIncome' => $totalIncome,
]);

// Close the database connection
$conn->close();
?>