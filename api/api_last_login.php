<?php
error_reporting(0);
header("Access-Control-Allow-Origin: https://salesforcetunassft.com");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . '/koneksi.php';

if (!$conn) {
    echo json_encode(["ok" => false, "message" => "Koneksi database gagal."]);
    exit();
}

function fmtLastLogin($dt) {
    if (!$dt) return "Belum pernah login";
    $ts = strtotime($dt);
    if (!$ts) return "Belum pernah login";
    $diff = time() - $ts;
    if ($diff < 300) return "Online Sekarang";
    if ($diff < 3600) return max(1, floor($diff / 60)) . " mnt lalu";
    if (date('Y-m-d', $ts) === date('Y-m-d')) return "Hari ini " . date('H:i', $ts);
    if (date('Y-m-d', $ts) === date('Y-m-d', strtotime('-1 day'))) return "Kemarin " . date('H:i', $ts);
    return date('d M Y H:i', $ts);
}

$accounts = [];
$today = date('Y-m-d');
$totalSpv = 0;
$totalSales = 0;
$onlineNow = 0;
$loggedInToday = 0;
$neverLoggedIn = 0;

// 1. Ambil akun SPV aktif (TIDAK termasuk Kacab)
$resSpv = @$conn->query("SELECT id, username, nama_lengkap, foto, last_active,
    CASE WHEN last_active >= DATE_SUB(NOW(), INTERVAL 5 MINUTE) THEN 1 ELSE 0 END AS is_online
    FROM spv_accounts
    WHERE TRIM(COALESCE(nama_lengkap, '')) != ''
    ORDER BY (last_active IS NULL) ASC, last_active DESC, nama_lengkap ASC");
if ($resSpv) {
    while ($r = $resSpv->fetch_assoc()) {
        $isOn = intval($r['is_online']) === 1;
        $la = $r['last_active'] ?: null;
        $totalSpv++;
        if ($isOn) $onlineNow++;
        if ($la && substr($la, 0, 10) === $today) $loggedInToday++;
        if (!$la) $neverLoggedIn++;
        $accounts[] = [
            'id' => intval($r['id']),
            'role' => 'SPV',
            'username' => $r['username'],
            'nama_lengkap' => $r['nama_lengkap'],
            'spv' => $r['nama_lengkap'],
            'tingkatan' => 'Supervisor',
            'foto' => $r['foto'] ?? '',
            'last_active' => $la,
            'last_active_formatted' => fmtLastLogin($la),
            'is_online' => $isOn
        ];
    }
}

// 2. Ambil akun Sales aktif (TIDAK termasuk Kacab)
$resSales = @$conn->query("SELECT id, username, nama_lengkap, nama_spv, tingkatan, foto, last_active,
    CASE WHEN last_active >= DATE_SUB(NOW(), INTERVAL 5 MINUTE) THEN 1 ELSE 0 END AS is_online
    FROM sales_accounts
    WHERE is_active = 1 AND TRIM(COALESCE(nama_lengkap, '')) != ''
    ORDER BY (last_active IS NULL) ASC, last_active DESC, nama_lengkap ASC");
if ($resSales) {
    while ($r = $resSales->fetch_assoc()) {
        $isOn = intval($r['is_online']) === 1;
        $la = $r['last_active'] ?: null;
        $totalSales++;
        if ($isOn) $onlineNow++;
        if ($la && substr($la, 0, 10) === $today) $loggedInToday++;
        if (!$la) $neverLoggedIn++;
        $accounts[] = [
            'id' => intval($r['id']),
            'role' => 'Sales',
            'username' => $r['username'],
            'nama_lengkap' => $r['nama_lengkap'],
            'spv' => $r['nama_spv'] ?: '-',
            'tingkatan' => $r['tingkatan'] ?: 'Sales',
            'foto' => $r['foto'] ?? '',
            'last_active' => $la,
            'last_active_formatted' => fmtLastLogin($la),
            'is_online' => $isOn
        ];
    }
}

// Urutkan gabungan SPV + Sales berdasarkan waktu login terakhir terbaru
usort($accounts, function ($a, $b) {
    $ta = $a['last_active'] ? strtotime($a['last_active']) : 0;
    $tb = $b['last_active'] ? strtotime($b['last_active']) : 0;
    if ($ta === $tb) return strcmp($a['nama_lengkap'], $b['nama_lengkap']);
    return $tb <=> $ta;
});

echo json_encode([
    'ok' => true,
    'summary' => [
        'total_accounts' => $totalSpv + $totalSales,
        'total_spv' => $totalSpv,
        'total_sales' => $totalSales,
        'online_now' => $onlineNow,
        'logged_in_today' => $loggedInToday,
        'never_logged_in' => $neverLoggedIn
    ],
    'data' => $accounts
]);
$conn->close();
