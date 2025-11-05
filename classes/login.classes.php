<?php

class Login extends dbconn{

    protected function getUser($uid, $pwd) {
        $conn = $this->connect();
    
        // Prepare the SQL statement using a prepared statement
        $stmt = $conn->prepare('SELECT user_type, pwd, users_id, username FROM users WHERE username = ?');
    
        if ($stmt) {
            $stmt->bind_param("s", $uid); // Bind the parameter
    
            if ($stmt->execute()) {
                // Get the result
                $result = $stmt->get_result();
    
                if ($result->num_rows == 1) {
                    $user = $result->fetch_assoc();
    
                    // Verify the password
                    if (password_verify($pwd, $user["pwd"])) {
                        // Password is correct, set session variables
                        session_start();
                        $_SESSION["userid"] = $user["users_id"];
                        $_SESSION["useruid"] = $user["username"];
                        $_SESSION["userspos"] = $user["user_type"];
                        return "success";
                    } else {
                        // Incorrect password
                        return "wrongpassword";
                    }
                } else {
                    // User not found
                    return "usernotfound";
                }
            } else {
                // Handle the case where the statement execution fails
                return "stmtfailed";
            }
        } else {
            // Handle the case where the prepared statement cannot be created
            return "stmtfailed";
        }
    }
    
}


?>