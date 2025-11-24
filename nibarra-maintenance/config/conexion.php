<?php
$host = "localhost";
$user = "root"; // usuario por defecto de XAMPP
$pass = "";
$dbname = "nibarra_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}
?>
