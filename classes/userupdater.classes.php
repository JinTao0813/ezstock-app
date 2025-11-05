<?php

class UserUpdater extends dbconn {
    private $conn;

    public function __construct() {
        // Create a new instance of the dbconn class and assign it to the $conn property
        $dbconn = new dbconn();
        $this->conn = $dbconn->connect();
    }

    public function updateUser($params) {
        $userID = $params['userID'];
        $username = $params['username'];
        $password = $params['password'];
        $userPosition = $params['userPosition'];

        $sql = "UPDATE users SET user_type = ?, pwd = ?, username = ? WHERE users_id = ?";
        $stmt = $this->conn->prepare($sql);
    
        if ($stmt) {
            $stmt->bind_param('sssi', $userPosition, $password, $username, $userID);
    
            if ($stmt->execute()) {
                return "User updated successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "User update failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }

    public function addUser($params) {
        $username = $params['username'];
        $userPosition = $params['userPosition'];
        $password = $params['password'];

        // Check if the username already exists
        if ($this->isUsernameExists($username)) {
            return "Username already exists";
        }

        $sql = "INSERT INTO users (username, pwd, user_type) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('sss', $username, $password, $userPosition);

            if ($stmt->execute()) {
                return "User added successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "User addition failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }

    public function deleteUser($userID)
    {
        $sql = "DELETE FROM users WHERE users_id = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('i', $userID);

            if ($stmt->execute()) {
                return "User deleted successfully";
            } else {
                // Add this line to see the error message:
                echo "Error: " . $stmt->error;
                return "User deletion failed";
            }
        } else {
            return "Statement preparation failed";
        }
    }

    private function isUsernameExists($username) {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $stmt->store_result();
            return $stmt->num_rows > 0;
        } else {
            // Add this line to see the error message:
            echo "Error: ";
            return false;
        }
    }
}
?>
