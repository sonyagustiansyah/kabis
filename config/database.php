<?php
$host = "localhost";
$user = "u128319866_kabis";
$pass = "@Kabis123";
$db   = "u128319866_kabis";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
