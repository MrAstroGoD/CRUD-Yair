<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "crud";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>