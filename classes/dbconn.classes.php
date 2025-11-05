<?php

class dbconn {
    public function connect() {
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "fypims";

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check if the connection is still valid; if not, reconnect
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        } elseif (!$conn->ping()) {
            $conn->close(); // Close the invalid connection
            $conn = new mysqli($servername, $username, $password, $dbname);
        }

        return $conn;
    }
}


?>