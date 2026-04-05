<?php 
// Sesuaikan dengan data dari panel Database DomCloud kamu tadi
$host = "localhost";
$user = "beneficial-crack-rem"; // Username dari panel
$pass = "aji12345";                  // Password yang kamu buat di panel
$db   = "beneficial_crack_rem_dbpw192_18410100054"; // Nama database di panel

$conn = mysqli_connect($host, $user, $pass, $db);

// Tambahkan ini untuk mengecek jika koneksi gagal
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>