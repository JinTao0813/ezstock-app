<?php

class Signup extends dbconn {
    
    protected function setUser($uid, $pwd) {
        // Check if the database connection is available
        $conn = $this->connect();
    
        // Prepare the SQL statement using a prepared statement
        $sql = "INSERT INTO users (username, pwd) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
    
        if ($stmt) {
            // Hash the password
            $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);
    
            // Bind the parameters and execute the statement
            $stmt->bind_param("ss", $uid, $hashedPwd);
    
            if ($stmt->execute()) {
                // Registration was successful
                $stmt->close();
                $conn->close();
                return true;
            } else {
                // Handle the case where the statement execution fails
                $stmt->close();
                $conn->close();
                return false; // You can also log an error or provide more detailed information
            }
        } else {
            // Handle the case where the prepared statement cannot be created
            $conn->close();
            return false; // You can also log an error or provide more detailed information
        }
    }

    protected function checkUser($uid) {
        $stmt = $this->connect()->prepare('SELECT users_id FROM users WHERE username = ?');
        $stmt->bind_param("s", $uid); // Bind the parameter
    
        if ($stmt->execute()) {
            $stmt->store_result(); // Store the result
    
            if ($stmt->num_rows > 0) {
                return false; // Username already exists
            } else {
                return true; // Username is available
            }
        } else {
            // Handle the case where the statement execution fails
            header("location: ../index.php?error=stmtfailed");
            exit();
        }
    }
}

  
 

?>