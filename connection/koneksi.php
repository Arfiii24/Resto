<?php
// koneksi.php
$host = "localhost";
$user = "root";          // sesuaikan dengan user MySQL Anda
$password = "";          // sesuaikan dengan password MySQL Anda
$database = "db_web_restoran";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
