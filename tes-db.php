<?php
require "koneksi.php";
echo "Koneksi berhasil. ";
$r = $koneksi->query("SELECT COUNT(*) AS total FROM Tamu");
echo "Jumlah baris di Tamu: " . $r->fetch_assoc()["total"];