<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

$conn = mysqli_connect("localhost", "root", "", "pasar_malam");

if (!$conn) {
    die(json_encode(["error" => "Koneksi Gagal"]));
}

$result = mysqli_query($conn, "SELECT * FROM products");
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = [
        "id"        => (int)$row['id'],
        "name"      => (string)$row['name'],
        "price"     => (double)$row['price'],
        "image_url" => (string)$row['image_url'],
        "category"  => (string)$row['category']
    ];
}
echo json_encode($products);
?>