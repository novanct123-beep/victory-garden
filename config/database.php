<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_victory_garden";

$conn = mysqli_connect($host,$user, $pass,$db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Nomor WhatsApp Admin Victory Garden (format 62...)
define('WA_NUMBER', '6281234567890'); 
?>