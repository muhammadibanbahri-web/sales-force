<?php
// Matikan error bawaan PHP agar format JSON tidak rusak jika ada masalah
error_reporting(0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

// Panggil file koneksi database
require 'koneksi.php';

$data = [];
$loadedFromDb = false;

if ($conn instanceof mysqli) {
    $query = "SELECT * FROM merchandise_parts ORDER BY id DESC";
    $result = @$conn->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $loadedFromDb = count($data) > 0;
    }
    @$conn->close();
}

if (!$loadedFromDb) {
    $candidates = [
        __DIR__ . '/../data/merchandise_parts.json',
        __DIR__ . '/../../data/merchandise_parts.json',
    ];
    foreach ($candidates as $path) {
        if (file_exists($path)) {
            $raw = @file_get_contents($path);
            $decoded = $raw ? json_decode($raw, true) : null;
            if (is_array($decoded) && count($decoded) > 0) {
                $data = $decoded;
                break;
            }
        }
    }
}

echo json_encode(["ok" => true, "data" => $data], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
