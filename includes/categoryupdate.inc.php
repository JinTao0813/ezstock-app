<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include your database connection file here
include_once "../classes/dbconn.classes.php";
include_once "../classes/categoryupdater.classes.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['submit'])) { // Check for the correct submit button
        // Instantiate CategoryUpdater class and pass the database connection
        $categoryUpdater = new CategoryUpdater();

        // Retrieve form data
        $categoryId = $_POST['category_id'];
        $categoryName = $_POST['category_name'];
        $status = $_POST['status'];

        // Prepare parameters
        $parameters = [
            'category_id' => $categoryId,
            'category_name' => $categoryName,
            'status' => $status
            // Add other fields as needed
        ];

        // Add the new category
        $resultMessage = $categoryUpdater->addCategory($parameters);

        // Handle the result message appropriately, for example, display it to the user.
        if ($resultMessage === "Category added successfully") {
            // Success message handling
            echo "Category added successfully";
        } else {
            // Error message handling
            echo "Category addition failed";
        }

        // Redirect or do any other necessary actions
        // header("location: ../categories.php?error=none");
    } elseif (isset($_POST['submitEditCategory'])) { // Check for the correct submit button
        // Instantiate CategoryUpdater class and pass the database connection
        $categoryUpdater = new CategoryUpdater();

        // Retrieve form data
        $categoryId = $_POST['category_id'];
        $categoryName = $_POST['category_name'];
        $status = $_POST['status'];

        // Prepare parameters
        $parameters = [
            'category_id' => $categoryId,
            'category_name' => $categoryName,
            'status' => $status
            // Add other fields as needed
        ];

        // Update the category
        $resultMessage = $categoryUpdater->updateCategory($parameters);

        // Handle the result message appropriately, for example, display it to the user.
        if ($resultMessage === "Category updated successfully") {
            // Success message handling
            echo "<script>
            alert('Category updated successfully');
            window.location.href = '../category.php';
            </script>";        } 
            else {
            // Error message handling
            echo "<script>
            alert('Category updated unsuccessfully');
            window.location.href = '../edit/edit_category.php';
            </script>";             }

        // Redirect or do any other necessary actions
        // header("location: ../categories.php?error=none");
    } elseif (isset($_POST['delete'])) { // Check for the "delete" action
        // Instantiate CategoryUpdater class and pass the database connection
        $categoryUpdater = new CategoryUpdater();

        // Retrieve form data for deletion
        $categoryId = $_POST['delete_category_id'];

        // Prepare parameters
        $parameters = [
            'category_id' => $categoryId
        ];

        // Delete the category
        $resultMessage = $categoryUpdater->deleteCategory($parameters);

        // Handle the result message appropriately, for example, display it to the user.
        if ($resultMessage === "Category deleted successfully") {
            // Success message handling
            echo "Category deleted successfully";
        } else {
            // Error message handling
            echo "Category deletion failed";
        }

        // Redirect or do any other necessary actions
        // header("location: ../categories.php?error=none");
    }
} else {
    // Redirect to an error page or handle the situation as needed
    header("Location: ../error.php");
    exit();
}
?>
