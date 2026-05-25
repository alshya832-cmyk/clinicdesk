<?php

require_once __DIR__ . '/../config/database.php';

class AppointmentModel {
    
    private $db;

    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    public function getAll() {
        $query = "SELECT appointments.*, users.name AS patient_name 
                  FROM appointments 
                  JOIN users ON appointments.patient_id = users.id";
        $result = mysqli_query($this->db, $query);
        
        $data = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function updateStatus($id, $status) {
        $id = (int)$id;
        $status = mysqli_real_escape_string($this->db, $status);
        $query = "UPDATE appointments SET status = '$status' WHERE id = $id";
        return mysqli_query($this->db, $query);
    }
}