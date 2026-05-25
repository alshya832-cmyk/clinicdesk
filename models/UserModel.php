<?php

require_once __DIR__ . '/../config/database.php';

class UserModel {
    
    private $db;

    public function __construct() {
        global $conn; 
        $this->db = $conn;
    }

    public function getUserByEmail($email) {
        $email = mysqli_real_escape_string($this->db, $email);
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($this->db, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }
}