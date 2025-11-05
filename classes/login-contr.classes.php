<?php

class LoginContr extends Login{
    private $uid;
    private $pwd;
    
    public function __construct($uid, $pwd){
        $this->uid = $uid;
        $this->pwd = $pwd;
    }
    public function loginUser() {
        if ($this->emptyInput() == false) {
            header("location: ../index.php?error=emptyinput");
            exit();
        }
    
        $loginResult = $this->getUser($this->uid, $this->pwd);
    
        // Check the result of the login attempt
        switch ($loginResult) {
            case "success":
                // Redirect to the success page or do something after successful login
                header("location: ../index.php?error=success.php");
                exit();
            case "wrongpassword":
                // Display an error message for incorrect password
                header("location: ../index.php?error=wrongpassword");
                exit();
            case "usernotfound":
                // Display an error message for user not found
                header("location: ../index.php?error=usernotfound");
                exit();
            case "stmtfailed":
                // Handle statement execution failure
                header("location: ../index.php?error=stmtfailed");
                exit();
        }
    }
    

    private function emptyInput() {
        if(empty($this->uid) || empty($this->pwd)) {
            $result = false;
        }
        else{
            $result = true;

        }
        return $result;
        }
}

?>