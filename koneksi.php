
<?php
$koneksi = mysqli_connect("localhost", "root", "", "tugas");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
