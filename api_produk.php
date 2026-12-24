<?php
require_once "koneksi.php";

header("Content-Type: application/json; charset=UTF-8");

$query = mysqli_query(
    $conn,
    "SELECT id, nama, deskripsi, harga FROM produk ORDER BY id DESC"
);

if (!$query) {
    http_response_code(500);
    echo json_encode(["error" => "Gagal mengambil data produk"]);
    exit;
}

$data = mysqli_fetch_all($query, MYSQLI_ASSOC);

echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>
