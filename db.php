<?php
$host = "localhost";
$user = "root";   // username MySQL
$pass = "";       // password MySQL (biasanya kosong di XAMPP/Laragon)
$db   = "crud_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
