<?php
error_reporting(0);
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/koneksi.php';

if ($conn) {
    @$conn->query("CREATE TABLE IF NOT EXISTS foto_timemark_overrides (
        file_name VARCHAR(255) PRIMARY KEY,
        waktu VARCHAR(255) NOT NULL DEFAULT '',
        tempat TEXT NOT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $overrides = [];
    if ($conn) {
        $res = @$conn->query("SELECT file_name, waktu, tempat FROM foto_timemark_overrides");
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $overrides[$r['file_name']] = [
                    'waktu' => $r['waktu'],
                    'tempat' => $r['tempat']
                ];
            }
        }
    }
    echo json_encode(['status' => 'success', 'data' => $overrides]);
    exit();
}

$raw = file_get_contents('php://input');
$body = json_decode($raw, true);
$fname = trim((string)($body['file_name'] ?? ''));
$waktu = trim((string)($body['waktu'] ?? ''));
$tempat = trim((string)($body['tempat'] ?? ''));

if ($fname === '') {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'file_name wajib diisi']);
    exit();
}

$okDb = false;
if ($conn) {
    $stmt = $conn->prepare("INSERT INTO foto_timemark_overrides (file_name, waktu, tempat) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE waktu = VALUES(waktu), tempat = VALUES(tempat)");
    if ($stmt) {
        $stmt->bind_param("sss", $fname, $waktu, $tempat);
        $okDb = $stmt->execute();
        $stmt->close();
    }
}

// Update JSON cache files if writable
$root = dirname(__DIR__);
foreach ([$root . '/data/foto_timemark_meta.json', dirname($root) . '/data/foto_timemark_meta.json', dirname($root) . '/public/data/foto_timemark_meta.json'] as $jp) {
    if (file_exists($jp) && is_writable($jp)) {
        $arr = json_decode(file_get_contents($jp), true);
        if (!is_array($arr)) $arr = [];
        if ($waktu === '' && $tempat === '') {
            unset($arr[$fname]);
        } else {
            $arr[$fname] = ['waktu' => $waktu, 'tempat' => $tempat];
        }
        @file_put_contents($jp, json_encode($arr, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}

echo json_encode([
    'status' => 'success',
    'saved_db' => $okDb,
    'file_name' => $fname,
    'waktu' => $waktu,
    'tempat' => $tempat
]);
