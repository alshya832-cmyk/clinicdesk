<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "clinicdesk";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error: " . $conn->connect_error);
}

$conn->set_charset("utf8");