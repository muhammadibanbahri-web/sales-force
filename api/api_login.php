<?php
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}
// Dynamic CORS header support (restrict to same-origin / Kircon domains)
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$allowedOrigins = [
    'https://salesforcetunassft.com',
    'https://www.salesforcetunassft.com',
    'https://kircon146.id',
    'https://www.kircon146.id',
    'http://localhost',
    'http://127.0.0.1'
];
if ($origin && in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: $origin");
} else {
    header("Access-Control-Allow-Origin: https://salesforcetunassft.com");
}
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

function verifyAndRehashPassword($inputPassword, $dbPassword, $table, $id, $conn) {
    if (password_verify($inputPassword, $dbPassword)) {
        return true;
    }
    if ($inputPassword === $dbPassword || md5($inputPassword) === $dbPassword) {
        // Transparently upgrade plaintext/md5 password to hash in DB
        $newHash = password_hash($inputPassword, PASSWORD_DEFAULT);
        $conn->query("UPDATE {$table} SET password = '{$conn->real_escape_string($newHash)}' WHERE id = " . intval($id));
        return true;
    }
    return false;
}

function checkOtherRoleMessage($username, $password, $loginType, $conn) {
    if ($loginType !== 'spv') {
        if ($username === 'rahma.spv') {
            return "Akun Bu Rahma terdaftar sebagai Wiraniaga / Calon SPV (Tim Pak Ryan). Silakan login dengan username 'rahma' pada halaman Login Sales.";
        }
        $res = $conn->query("SELECT id, password FROM spv_accounts WHERE username = '$username'");
        if ($res && $res->num_rows > 0) {
            $user = $res->fetch_assoc();
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                return "Akun Anda adalah akun Supervisor. Silakan login melalui halaman Portal SPV.";
            }
        }
    }
    if ($loginType !== 'kacab') {
        $res = $conn->query("SELECT id, password FROM kacab_accounts WHERE username = '$username'");
        if ($res && $res->num_rows > 0) {
            $user = $res->fetch_assoc();
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                return "Akun Anda adalah akun Kepala Cabang. Silakan login melalui halaman Portal Kacab.";
            }
        }
    }
    if ($loginType !== 'sales') {
        $res = $conn->query("SELECT id, password FROM sales_accounts WHERE username = '$username'");
        if ($res && $res->num_rows > 0) {
            $user = $res->fetch_assoc();
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                return "Akun Anda adalah akun Sales Consultant. Silakan login melalui halaman Login Sales.";
            }
        }
    }
    return null;
}

try {
    require_once 'koneksi.php';

    $rawInput = !empty($GLOBALS['RAW_INPUT_CONTENT']) ? $GLOBALS['RAW_INPUT_CONTENT'] : (php_sapi_name() !== 'cli' ? file_get_contents("php://input") : '');
    $data = json_decode($rawInput);

    if (!empty($data->username) && !empty($data->password)) {
        $username = $conn->real_escape_string($data->username);
        $password = $data->password;
        $login_type = isset($data->login_type) ? $data->login_type : 'sales'; // 'sales', 'spv', or 'kacab'

function normalizePhotoUrl($foto) {
    $f = trim($foto ?? '');
    if (!$f) return '';
    if (str_starts_with($f, 'http://') && !str_contains($f, 'localhost')) {
        return 'https://' . substr($f, 7);
    }
    if (str_starts_with($f, 'uploads/')) {
        return '/' . $f;
    }
    return $f;
}

        if ($login_type === 'sales') {
            if (!$conn) {
                echo json_encode(["ok" => false, "message" => "Koneksi database cabang tidak tersedia."]);
                exit();
            }

            // Cek kolom cabang jika tersedia untuk memastikan hanya akun Cabang Kiara Condong (#146)
            $hasCabangCol = false;
            $chkCab = @$conn->query("SHOW COLUMNS FROM sales_accounts LIKE 'cabang'");
            if ($chkCab && $chkCab->num_rows > 0) {
                $hasCabangCol = true;
            }
            $cabangSelect = $hasCabangCol ? ", cabang" : "";

            // Login KETAT: hanya username persis milik akun aktif yang sudah dibuat admin/kacab dan memiliki nama lengkap
            $unameTrim = trim((string)$data->username);
            $stmt = $conn->prepare("SELECT id, username, password, nama_lengkap, tingkatan, foto, nama_spv, is_active{$cabangSelect} FROM sales_accounts WHERE LOWER(TRIM(username)) = LOWER(?) LIMIT 1");
            $result = false;
            if ($stmt) {
                $stmt->bind_param("s", $unameTrim);
                $stmt->execute();
                $result = $stmt->get_result();
            }

            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                if (trim((string)($user['nama_lengkap'] ?? '')) === '') {
                    echo json_encode(["ok" => false, "message" => "Akun belum memiliki nama lengkap. Hubungi Admin Cabang Kiara Condong."]);
                    exit();
                }
                if (isset($user['is_active']) && intval($user['is_active']) === 0) {
                    echo json_encode(["ok" => false, "message" => "Akun wiraniaga ini sudah dinonaktifkan."]);
                    exit();
                }
                if ($hasCabangCol && !empty($user['cabang'])) {
                    $cLow = strtolower(trim($user['cabang']));
                    if (strpos($cLow, 'kiara') === false && strpos($cLow, 'kircon') === false && $cLow !== '146') {
                        echo json_encode(["ok" => false, "message" => "Akses ditolak: sistem ini khusus karyawan Tunas Toyota Cabang Kiaracondong (#146)."]);
                        exit();
                    }
                }
                if (verifyAndRehashPassword($password, $user['password'], 'sales_accounts', $user['id'], $conn)) {
                    @$conn->query("UPDATE sales_accounts SET last_active = NOW(), is_online = 1 WHERE id = " . intval($user['id']));
                    $_SESSION['sft_auth'] = true;
                    $_SESSION['sft_role'] = 'sales';
                    $_SESSION['sft_user_id'] = intval($user['id']);
                    $_SESSION['sft_username'] = $user['username'] ?? $unameTrim;
                    $_SESSION['sft_cabang'] = 'Tunas Toyota Kiara Condong';
                    echo json_encode([
                        "ok" => true,
                        "message" => "Login berhasil",
                        "sales" => [
                            "id" => $user['id'],
                            "username" => $user['username'] ?? $unameTrim,
                            "name" => $user['nama_lengkap'],
                            "foto" => normalizePhotoUrl($user['foto']),
                            "spv" => $user['nama_spv'],
                            "peran" => "Sales Consultant",
                            "tingkatan" => $user['tingkatan'] ?? "Executive",
                            "cabang" => "Tunas Toyota Kiara Condong"
                        ]
                    ]);
                    exit();
                }
            }

            $otherMsg = checkOtherRoleMessage($username, $password, 'sales', $conn);
            if ($otherMsg) {
                echo json_encode(["ok" => false, "message" => $otherMsg]);
            } else {
                echo json_encode(["ok" => false, "message" => "Akses ditolak: akun tidak terdaftar atau password salah! Hanya akun sales resmi Cabang Kiaracondong yang dapat masuk."]);
            }

        } elseif ($login_type === 'spv') {
            $query_spv = "SELECT id, username, password, nama_lengkap, foto FROM spv_accounts WHERE username = '$username'";
            $result_spv = $conn->query($query_spv);

            if ($result_spv && $result_spv->num_rows > 0) {
                $spv = $result_spv->fetch_assoc();
                if (verifyAndRehashPassword($password, $spv['password'], 'spv_accounts', $spv['id'], $conn)) {
                    @$conn->query("UPDATE spv_accounts SET last_active = NOW(), is_online = 1 WHERE id = " . intval($spv['id']));
                    $_SESSION['sft_auth'] = true;
                    $_SESSION['sft_role'] = 'spv';
                    $_SESSION['sft_user_id'] = intval($spv['id']);
                    $_SESSION['sft_username'] = $spv['username'] ?? $username;
                    $_SESSION['sft_cabang'] = 'Tunas Toyota Kiara Condong';
                    echo json_encode([
                        "ok" => true,
                        "message" => "Login berhasil sebagai Supervisor",
                        "sales" => [
                            "id" => $spv['id'],
                            "username" => $spv['username'] ?? $username,
                            "name" => $spv['nama_lengkap'],
                            "foto" => normalizePhotoUrl($spv['foto']),
                            "spv" => $spv['nama_lengkap'],
                            "peran" => "Supervisor",
                            "tingkatan" => "",
                            "cabang" => "Tunas Toyota Kiara Condong"
                        ]
                    ]);
                    exit();
                }
            }
            
            $otherMsg = checkOtherRoleMessage($username, $password, 'spv', $conn);
            if ($otherMsg) {
                echo json_encode(["ok" => false, "message" => $otherMsg]);
            } else {
                echo json_encode(["ok" => false, "message" => "Username atau password SPV salah!"]);
            }

        } elseif ($login_type === 'kacab') {
            // Pastikan tabel kacab_accounts ada
            try {
                $conn->query("CREATE TABLE IF NOT EXISTS kacab_accounts (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    username VARCHAR(50) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    nama_lengkap VARCHAR(100) NOT NULL,
                    foto VARCHAR(255) DEFAULT '',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )");

                $check_col = $conn->query("SHOW COLUMNS FROM kacab_accounts LIKE 'cabang'");
                if (!$check_col || $check_col->num_rows == 0) {
                    $conn->query("ALTER TABLE kacab_accounts ADD COLUMN cabang VARCHAR(100) DEFAULT 'Tunas Toyota Kiara Condong'");
                }

                $check_empty = $conn->query("SELECT id FROM kacab_accounts LIMIT 1");
                if (!$check_empty || $check_empty->num_rows == 0) {
                    $defHash = password_hash('kacab123', PASSWORD_DEFAULT);
                    $conn->query("INSERT INTO kacab_accounts (username, password, nama_lengkap, foto) 
                        VALUES ('dendi_holius', '$defHash', 'Dendi Holius', '')");
                } else {
                    $hasDendi = $conn->query("SELECT id FROM kacab_accounts WHERE username = 'dendi_holius' LIMIT 1");
                    if (!$hasDendi || $hasDendi->num_rows == 0) {
                        $conn->query("UPDATE kacab_accounts SET username = 'dendi_holius' WHERE username = 'kacab'");
                    }
                }
            } catch (Throwable $db_init_err) {
                // Abaikan error inisialisasi tabel
            }

            $query_kacab = "SELECT id, username, password, nama_lengkap, foto, cabang FROM kacab_accounts WHERE LOWER(TRIM(username)) = LOWER(?) LIMIT 1";
            $stmt_kacab = $conn->prepare($query_kacab);
            $result_kacab = false;
            if ($stmt_kacab) {
                $uTrimKacab = trim((string)$data->username);
                $stmt_kacab->bind_param("s", $uTrimKacab);
                $stmt_kacab->execute();
                $result_kacab = $stmt_kacab->get_result();
            }

            if ($result_kacab && $result_kacab->num_rows > 0) {
                $kacab = $result_kacab->fetch_assoc();
                $kCab = strtolower(trim($kacab['cabang'] ?? 'Tunas Toyota Kiara Condong'));
                if ($kCab !== '' && strpos($kCab, 'kiara') === false && strpos($kCab, 'kircon') === false) {
                    echo json_encode(["ok" => false, "message" => "Akses ditolak: akun bukan berasal dari Cabang Kiaracondong."]);
                    exit();
                }
                if (verifyAndRehashPassword($password, $kacab['password'], 'kacab_accounts', $kacab['id'], $conn)) {
                    $_SESSION['sft_auth'] = true;
                    $_SESSION['sft_role'] = 'kacab';
                    $_SESSION['sft_user_id'] = intval($kacab['id']);
                    $_SESSION['sft_username'] = $kacab['username'] ?? $username;
                    $_SESSION['sft_cabang'] = 'Tunas Toyota Kiara Condong';
                    echo json_encode([
                        "ok" => true,
                        "message" => "Login berhasil sebagai Kepala Cabang",
                        "sales" => [
                            "id" => $kacab['id'],
                            "username" => $kacab['username'] ?? $username,
                            "name" => $kacab['nama_lengkap'],
                            "foto" => normalizePhotoUrl($kacab['foto'] ?? ''),
                            "spv" => "Kepala Cabang",
                            "peran" => "Kepala Cabang",
                            "tingkatan" => "Branch Manager",
                            "cabang" => $kacab['cabang'] ?? "Tunas Toyota Kiara Condong"
                        ]
                    ]);
                    exit();
                }
            }

            $otherMsg = checkOtherRoleMessage($username, $password, 'kacab', $conn);
            if ($otherMsg) {
                echo json_encode(["ok" => false, "message" => $otherMsg]);
            } else {
                echo json_encode(["ok" => false, "message" => "Username atau password Kepala Cabang salah!"]);
            }
        } else {
            echo json_encode(["ok" => false, "message" => "Tipe login tidak valid!"]);
        }
    } else {
        echo json_encode(["ok" => false, "message" => "Data tidak lengkap!"]);
    }
} catch (Throwable $e) {
    http_response_code(200);
    echo json_encode(["ok" => false, "message" => "Terjadi kesalahan server: " . $e->getMessage()]);
}

if (isset($conn) && $conn) {
    $conn->close();
}
?>