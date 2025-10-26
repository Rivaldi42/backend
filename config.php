<?php
$server = "localhost";
$user = "root";
$password = "";
$database = "smk_coding";

$conn = mysqli_connect($server, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
