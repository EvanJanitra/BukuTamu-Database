<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "buku_tamu";

$koneksi = new mysqli($host, $user, $pass, $db);
$koneksi->set_charset("utf8mb4");