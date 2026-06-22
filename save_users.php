<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ===== SESUAIKAN INI =====
$host   = 'localhost';
$dbname = 'pasar_malam';
$user   = 'root';
$pass   = '';
// =========================

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'DB Error: ' . $e->getMessage()]);
    exit;
}

$body = json_decode(file_get_contents('php://input'), true);

$uid   = $body['firebase_uid'] ?? '';
$nama  = $body['name']         ?? '';
$email = $body['email']        ?? '';

if (empty($uid) || empty($email)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'firebase_uid dan email wajib diisi']);
    exit;
}

// Kolom disesuaikan dengan tabel: uid, email, nama, created_at, last_login
$stmt = $pdo->prepare("
    INSERT INTO users (uid, email, nama, last_login)
    VALUES (:uid, :email, :nama, NOW())
    ON DUPLICATE KEY UPDATE
        nama       = VALUES(nama),
        email      = VALUES(email),
        last_login = NOW()
");

$stmt->execute([
    ':uid'   => $uid,
    ':email' => $email,
    ':nama'  => $nama,
]);

echo json_encode([
    'status'  => 'success',
    'message' => 'User berhasil disimpan',
    'data'    => ['uid' => $uid, 'email' => $email]
]);
