<?php
if (isset($_POST["submit"])) {
    // Add a new user
    // Assuming you have other form fields for the new user, adjust this part accordingly

    // Include the necessary class files
    require_once "../classes/dbconn.classes.php";
    require_once "../classes/userupdater.classes.php";

    // Instantiate UserUpdater class and pass the database connection
    $update = new UserUpdater();

    $parameters = [
        'username' => $_POST["newUsername"],
        'userPosition' => $_POST["newUserPosition"],
        'password' => password_hash($_POST["newPassword"], PASSWORD_DEFAULT)
    ];

    $resultMessage = $update->addUser($parameters);

    // Handle the result message appropriately
    if ($resultMessage === "User added successfully") {
        // Success message handling
        echo "User added successfully";
    } else {
        // Error message handling
        echo "User addition failed";
    }

    // Going back to the front page
    header("location: ../users.php?error=none");
} elseif (isset($_POST["submitEditUser"])) {
    // Update an existing user

    $userID = $_POST["editUserID"];
    $username = $_POST["editUsername"];
    $userPosition = $_POST["editUserPosition"];
    $currentPassword = $_POST["editPassword"];
    $newPassword = $_POST["editNewPassword"];

    // Include the necessary class files
    require_once "../classes/dbconn.classes.php";
    require_once "../classes/userupdater.classes.php";

    // Instantiate UserUpdater class and pass the database connection
    $update = new UserUpdater();

    // Check if a new password is provided
    if (!empty($newPassword)) {
        $hashedNewPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // Update the user with the new hashed password
        $parameters = [
            'userID' => $userID,
            'username' => $username,
            'userPosition' => $userPosition,
            'password' => $hashedNewPassword
        ];
    } else {
        // Update the user without changing the password
        $parameters = [
            'userID' => $userID,
            'username' => $username,
            'userPosition' => $userPosition,
            'password' => $currentPassword
        ];
    }

    // Update the user
    $resultMessage = $update->updateUser($parameters);

    // Handle the result message appropriately
    if ($resultMessage === "User updated successfully") {
        // Success message handling
        echo "User updated successfully";
    } else {
        // Error message handling
        echo "User update failed";
    }

    // Going back to the front page
    header("location: ../users.php?error=none");
} elseif (isset($_POST["delete"])) {
    // Delete an existing user

    $userID = $_POST["delete_users_id"];

    // Include the necessary class files
    require_once "../classes/dbconn.classes.php";
    require_once "../classes/userupdater.classes.php";

    // Instantiate UserUpdater class and pass the database connection
    $update = new UserUpdater();

    // Delete the user
    $resultMessage = $update->deleteUser($userID);

    // Handle the result message appropriately
    if ($resultMessage === "User deleted successfully") {
        // Success message handling
        echo "User deleted successfully";
    } else {
        // Error message handling
        echo "User deletion failed";
    }

    // Going back to the front page
    header("location: ../users.php?error=none");
}
?>
