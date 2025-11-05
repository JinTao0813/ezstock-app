<?php

class SignupContr extends Signup {
    private $uid;
    private $pwd;
    private $pwdRepeat;

    public function __construct($uid, $pwd, $pwdRepeat) {
        $this->uid = $uid;
        $this->pwd = $pwd;
        $this->pwdRepeat = $pwdRepeat;
    }

    public function signupUser() {
        if ($this->emptyInput()) {
            echo "Empty input detected"; // Add a debug message
            header("location: ../index.php?error=emptyinput");
            exit();
        }
    
        if ($this->invalidUid()) {
            echo "Invalid username detected"; // Add a debug message
            header("location: ../index.php?error=invalidusername");
            exit();
        }
    
        if ($this->pwdMatch() == true) {
            echo "Password mismatch detected"; // Add a debug message
            header("location: ../index.php?error=pwdmismatch");
            exit();
        }

        $this->setUser($this->uid, $this->pwd);
        
    }

    private function emptyInput() {
        if (empty($this->uid) || empty($this->pwd) || empty($this->pwdRepeat)) {
            return true; // Input is empty
        } else {
            return false; // Input is not empty
        }
    }
    
    private function invalidUid() {
        // Only check for invalid username if it's not empty
        if (!empty($this->uid) && !preg_match('/^[a-zA-Z0-9-]*$/', $this->uid)) {
            return true; // Invalid username
        } else {
            return false; // Valid username
        }
    }

    private function pwdMatch() {
        if ($this->pwd !== $this->pwdRepeat) {
            return true; // Passwords don't match
        } else {
            return false; // Passwords match
        }
    }
}


?>