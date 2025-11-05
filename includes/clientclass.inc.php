<?php
class ClientClass extends dbconn
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }


    public function getClientIDs() {
        $clientIDs = array();

        $sql = "SELECT client_id FROM clients";
        $result = $this->conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $clientIDs[] = $row['client_id'];
            }
        }

        return $clientIDs;
    }

    public function getClientName($clientID) {
        $clientName = '';

        $sql = "SELECT client_name FROM clients WHERE client_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $clientID);
        $stmt->execute();
        $stmt->bind_result($clientName);
        $stmt->fetch();
        $stmt->close();

        return $clientName;
    }
}


?>
