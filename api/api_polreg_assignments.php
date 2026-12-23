<?php
error_reporting(0);
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/koneksi.php';

if (!$conn) {
    echo json_encode(['status' => 'error', 'message' => 'Koneksi database gagal']);
    exit();
}

@$conn->query("CREATE TABLE IF NOT EXISTS polreg_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    district_id VARCHAR(80) NOT NULL DEFAULT '',
    district_name VARCHAR(120) NOT NULL DEFAULT '',
    target_location VARCHAR(255) NOT NULL DEFAULT '',
    activity_type VARCHAR(100) NOT NULL DEFAULT 'Residensial & FOA',
    sales_name VARCHAR(120) NOT NULL DEFAULT 'Semua Sales',
    assigned_by VARCHAR(120) NOT NULL DEFAULT 'SPV / Kacab',
    assigned_role VARCHAR(30) NOT NULL DEFAULT 'SPV',
    notes TEXT,
    status VARCHAR(30) NOT NULL DEFAULT 'Ditugaskan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Otomatis tutup penugasan hari-hari sebelumnya agar daftar tidak menumpuk
    @$conn->query("UPDATE polreg_assignments SET status = 'Selesai' WHERE status = 'Ditugaskan' AND DATE(created_at) < CURDATE()");

    $districtId = trim($_GET['district_id'] ?? '');
    $salesName = trim($_GET['sales_name'] ?? '');
    $activeOnly = intval($_GET['active_only'] ?? 0);

    $where = ["DATE(created_at) = CURDATE()"];
    if ($districtId !== '') {
        $dEsc = $conn->real_escape_string($districtId);
        $where[] = "district_id = '$dEsc'";
    }
    if ($salesName !== '') {
        $sEsc = $conn->real_escape_string(strtolower($salesName));
        $where[] = "(LOWER(TRIM(sales_name)) = '$sEsc' OR LOWER(TRIM(sales_name)) = 'semua sales')";
    }
    if ($activeOnly === 1) {
        $where[] = "status = 'Ditugaskan'";
    }

    $sql = "SELECT * FROM polreg_assignments WHERE " . implode(" AND ", $where) . " ORDER BY created_at DESC LIMIT 100";
    $res = $conn->query($sql);
    $rows = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
    }
    echo json_encode(['status' => 'success', 'data' => $rows]);
    exit();
}

$raw = file_get_contents('php://input');
$body = json_decode($raw, true);
$action = trim((string)($body['action'] ?? 'create'));

if ($action === 'complete') {
    $id = intval($body['id'] ?? 0);
    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE polreg_assignments SET status = 'Selesai' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    echo json_encode(['status' => 'success']);
    exit();
}

if ($action === 'delete') {
    $id = intval($body['id'] ?? 0);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM polreg_assignments WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    echo json_encode(['status' => 'success']);
    exit();
}

$districtId = trim((string)($body['district_id'] ?? ''));
$districtName = trim((string)($body['district_name'] ?? ''));
$targetLoc = trim((string)($body['target_location'] ?? ''));
$actType = trim((string)($body['activity_type'] ?? 'Residensial & FOA'));
$salesName = trim((string)($body['sales_name'] ?? 'Semua Sales'));
$assignedBy = trim((string)($body['assigned_by'] ?? 'SPV / Kacab'));
$assignedRole = trim((string)($body['assigned_role'] ?? 'SPV'));
$notes = trim((string)($body['notes'] ?? ''));

if ($districtName === '') {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'district_name wajib diisi']);
    exit();
}

$stmt = $conn->prepare("INSERT INTO polreg_assignments (district_id, district_name, target_location, activity_type, sales_name, assigned_by, assigned_role, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssss", $districtId, $districtName, $targetLoc, $actType, $salesName, $assignedBy, $assignedRole, $notes);
$ok = $stmt->execute();
$newId = $stmt->insert_id;
$stmt->close();

echo json_encode(['status' => $ok ? 'success' : 'error', 'id' => $newId]);
