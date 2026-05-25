<?php

require_once __DIR__ . '/../config/database.php';

class SpecializationModel {
    
    private $db;

    public function __construct() {
        global $conn;
        $this->db = $conn;
    }

    public function getAll() {
        $query = "SELECT * FROM specializations";
        $result = mysqli_query($this->db, $query);
        
        $data = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function create($name) {
        $name = mysqli_real_escape_string($this->db, $name);
        $query = "INSERT INTO specializations (name) VALUES ('$name')";
        return mysqli_query($this->db, $query);
    }

    public function delete($id) {
        $id = (int)$id;
        $query = "DELETE FROM specializations WHERE id = $id";
        return mysqli_query($this->db, $query);
    }
}