<?php
error_reporting(0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

require 'koneksi.php';

$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 500;
if ($limit <= 0) {
    $limit = 500;
}

$query = "SELECT id, nama_sales, tipe_aktivitas, keterangan, lokasi, foto, status, created_at FROM aktivitas ORDER BY id DESC LIMIT ?";
$stmt = $conn->prepare($query);

if ($stmt) {
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $rawSales = strtolower(trim((string)($row['nama_sales'] ?? '')));
            if ($rawSales === 'rahma' || $rawSales === 'rahmawati') {
                $row['nama_sales'] = 'RAHMAWATI';
            } elseif ($rawSales === 'yani' || $rawSales === 'yani andriyani') {
                $row['nama_sales'] = 'YANI ANDRIYANI';
            } elseif ($rawSales === 'fadhil muhammad' || $rawSales === 'udil') {
                $row['nama_sales'] = 'FADHIL MUHAMMAD';
            } elseif ($rawSales === 'fadil' || $rawSales === 'muhammad fadil fahmi rustandi') {
                $row['nama_sales'] = 'MUHAMMAD FADIL FAHMI RUSTANDI';
            }
            $data[] = $row;
        }
        echo json_encode(["status" => "success", "data" => $data]);
    } else {
        echo json_encode(["status" => "error", "message" => "Gagal mengambil data: " . $conn->error]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Gagal mempersiapkan query: " . $conn->error]);
}

$conn->close();
?>
