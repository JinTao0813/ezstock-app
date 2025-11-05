<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Include the necessary class files
    require_once "../classes/dbconn.classes.php";
    require_once "../classes/productupdater.classes.php";

    // Instantiate ProductUpdater class and pass the database connection
    $productUpdater = new ProductUpdater();

    // Check if the delete button is pressed
    if (isset($_POST['delete'])) {
        // Delete the product
        $productId = $_POST['delete_product_id'];
        
        // Running the deleteProduct method and capture the result message
        $resultMessage = $productUpdater->deleteProduct(['product_id' => $productId]);

        // Handle the result message appropriately
        if ($resultMessage === "Product deleted successfully") {
            // Success message handling
            echo $resultMessage;
        } else {
            // Error message handling
            echo $resultMessage;
        }

        // Redirect or do any other necessary actions
        header("location: ../product.php?error=none");
    } else {
        // Continue with updating or adding a product

        // Check if product_id is set in the submitted data
        if (isset($_POST['editProductID'])) {
            // Update existing product
            $productId = $_POST['editProductID'];

            // Running the updateProduct method and capture the result message
            $parameters = [
                'product_id' => $productId,
                'product_name' => $_POST['editProductName'],
                'description' => $_POST['editDescription'],
                'unit' => $_POST['editUnit'],
                'unit_price' => $_POST['editUnitPrice'],
                'quantity' => $_POST['editQuantityInStock'],
                'category_id' => $_POST['editCategoryID'],
                'status' => $_POST['editStatus'],
                // Add other fields as needed
            ];

            $resultMessage = $productUpdater->updateProduct($parameters);
        } else {
            // Add new product
            // Running the addProduct method and capture the result message
            $parameters = [
                'product_name' => $_POST['product_name'],
                'description' => $_POST['description'],
                'unit' => $_POST['unit'],
                'unit_price' => $_POST['unit_price'],
                'quantity' => $_POST['quantity'],
                'category_id' => $_POST['category_id'],
                'status' => $_POST['status'],
                // Add other fields as needed
            ];

            $resultMessage = $productUpdater->addProduct($parameters);
        }

        // Handle the result message appropriately, for example, display it to the user.
        if ($resultMessage === "Product updated successfully" || $resultMessage === "Product added successfully") {
            // Success message handling
            echo "<script>
            alert('Category updated successfully');
            window.location.href = '../product.php';
            </script>";         
        } else {
            // Error message handling
            echo "<script>
            alert('Category updated unsuccessfully');
            window.location.href = '../edit_product.php';
            </script>";          }

        // Going back to the front page
        header("location: ../product.php?error=none");
    }
}
?>
