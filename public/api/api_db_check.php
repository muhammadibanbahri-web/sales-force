<?php
header('Content-Type: application/json; charset=UTF-8');
require_once __DIR__ . '/koneksi.php';
if ($conn instanceof mysqli) {
    echo json_encode(['ok' => true, 'host_info' => $conn->host_info]);
    exit;
}
$hosts = ['localhost', '127.0.0.1', 'srv1412.hstgr.io'];
$errs = [];
mysqli_report(MYSQLI_REPORT_OFF);
foreach ($hosts as $h) {
    $c = mysqli_init();
    $c->options(MYSQLI_OPT_CONNECT_TIMEOUT, 2);
    $ok = @$c->real_connect($h, $user, $pass, $db, 3306);
    $errs[$h] = $ok ? 'OK' : ($c->connect_errno . ': ' . $c->connect_error);
    if ($ok) $c->close();
}
echo json_encode(['ok' => false, 'user' => $user, 'db' => $db, 'results' => $errs]);
