
<?php
header("Content-Type: application/json; charset=UTF-8");

include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM produk");

if (!$query) {
    http_response_code(500);
    echo json_encode([
        "error" => mysqli_error($koneksi)
    ]);
    exit;
}

$data = [];

while ($row = mysqli_fetch_assoc($query)) {
    $data[] = [
        "nama" => $row["nama"],
        "deskripsi" => $row["deskripsi"],
        "harga" => $row["harga"]
    ];
}

echo json_encode($data);
?>
