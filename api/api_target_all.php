<?php
error_reporting(0);
mysqli_report(MYSQLI_REPORT_OFF);
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/koneksi.php';

// Check table structure
$checkTable = $conn->query("SHOW TABLES LIKE 'target_do_bulanan'");
if ($checkTable && $checkTable->num_rows === 0) {
    $conn->query("CREATE TABLE IF NOT EXISTS target_do_bulanan (
        id_target_bulanan INT AUTO_INCREMENT PRIMARY KEY,
        sales_account_id INT NOT NULL,
        periode_bulan INT NOT NULL,
        periode_tahun INT DEFAULT 2026,
        target_spk INT NOT NULL DEFAULT 0,
        target_do INT NOT NULL DEFAULT 0,
        realisasi_spk INT NOT NULL DEFAULT 0,
        realisasi_do INT NOT NULL DEFAULT 0,
        plan_spk VARCHAR(255) DEFAULT '',
        target_total INT NOT NULL DEFAULT 0,
        UNIQUE KEY sales_month_year (sales_account_id, periode_bulan, periode_tahun)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    if (isset($_GET['action']) && $_GET['action'] === 'pencapaian_team') {
        $spvFilter = trim((string)($_GET['spv'] ?? ''));
        $yearParam = intval($_GET['tahun'] ?? 2026);
        if ($yearParam < 2024 || $yearParam > 2030) $yearParam = 2026;
        $monthParam = intval($_GET['bulan'] ?? 0);
        if ($monthParam < 0 || $monthParam > 12) $monthParam = 0;
        $forceSync = (isset($_GET['sync']) && $_GET['sync'] === '1');

        $monthNamesId = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
        $targetMonthName = ($monthParam >= 1 && $monthParam <= 12) ? $monthNamesId[$monthParam] : '';
        $matchesMonthStr = function($val) use ($monthParam) {
            if ($monthParam === 0) return true;
            $v = strtolower(trim((string)$val));
            if ($v === '') return false;
            $mPatterns = [
                1 => ['januari', 'january', 'jan'],
                2 => ['februari', 'february', 'feb'],
                3 => ['maret', 'march', 'mar'],
                4 => ['april', 'apr'],
                5 => ['mei', 'may'],
                6 => ['juni', 'june', 'jun'],
                7 => ['juli', 'july', 'jul'],
                8 => ['agustus', 'august', 'agu', 'aug'],
                9 => ['september', 'sep', 'sept'],
                10 => ['oktober', 'october', 'okt', 'oct'],
                11 => ['november', 'nov'],
                12 => ['desember', 'december', 'des', 'dec']
            ];
            foreach ($mPatterns[$monthParam] as $pat) {
                if (preg_match('/\b' . preg_quote($pat, '/') . '\b/i', $v)) return true;
            }
            if (preg_match('/^\d{4}[-\/](\d{1,2})[-\/]\d{1,2}/', $v, $dm)) return intval($dm[1]) === $monthParam;
            if (preg_match('/^\d{1,2}[-\/](\d{1,2})[-\/]\d{2,4}/', $v, $dm)) return intval($dm[1]) === $monthParam;
            if (is_numeric($v) && intval($v) === $monthParam) return true;
            return false;
        };

        if (file_exists(__DIR__ . '/sheet_target_sales_helper.php')) {
            require_once __DIR__ . '/sheet_target_sales_helper.php';
        }

        $fetchCsvTeam = function($url, $cacheName, $ttl = 120) use ($forceSync) {
            $cacheFile = __DIR__ . '/../storage/' . $cacheName;
            if (!$forceSync && file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $ttl) {
                $txt = @file_get_contents($cacheFile);
                if ($txt) return $txt;
            }
            $fetchUrl = $url . ($forceSync ? (strpos($url, '?') !== false ? '&' : '?') . '_t=' . time() : '');
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $fetchUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_USERAGENT => 'Mozilla/5.0',
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 10
            ]);
            $csv = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($code === 200 && !empty($csv) && stripos($csv, '<!doctype') === false && stripos($csv, '<html') === false) {
                if (!is_dir(dirname($cacheFile))) @mkdir(dirname($cacheFile), 0777, true);
                @file_put_contents($cacheFile, $csv);
                return $csv;
            }
            return file_exists($cacheFile) ? (@file_get_contents($cacheFile) ?: '') : '';
        };

        // 1. Load DO Roster (2026 vs 2027)
        $rosterRaw = [];
        if ($yearParam >= 2027 && function_exists('fetchTargetSales2027SheetDataPhp')) {
            $ts27 = fetchTargetSales2027SheetDataPhp($forceSync);
            $rosterRaw = ($ts27 && !empty($ts27['roster'])) ? $ts27['roster'] : [];
            if ($conn && !$conn->connect_error && !empty($rosterRaw)) {
                $monthWhere = ($monthParam >= 1 && $monthParam <= 12) ? " AND t.periode_bulan = $monthParam" : "";
                $qDb = $conn->query("SELECT t.sales_account_id, s.nama_lengkap, s.username, SUM(t.realisasi_do) as act_do FROM target_do_bulanan t JOIN sales_accounts s ON t.sales_account_id = s.id WHERE t.periode_tahun = $yearParam$monthWhere GROUP BY t.sales_account_id");
                $dbActMap = [];
                if ($qDb) {
                    while ($dr = $qDb->fetch_assoc()) {
                        $k1 = function_exists('normSalesKey') ? normSalesKey($dr['nama_lengkap'] ?? '') : '';
                        $k2 = function_exists('normSalesKey') ? normSalesKey($dr['username'] ?? '') : '';
                        if ($k1) $dbActMap[$k1] = intval($dr['act_do']);
                        if ($k2 && !isset($dbActMap[$k2])) $dbActMap[$k2] = intval($dr['act_do']);
                    }
                }
                foreach ($rosterRaw as &$rr) {
                    $nk = $rr['norm'] ?? '';
                    $rr['real_do_year'] = $dbActMap[$nk] ?? 0;
                    if ($monthParam >= 1 && $monthParam <= 12) {
                        $rr['target_do_year'] = intval($rr['months'][$monthParam]['target'] ?? 0);
                    }
                }
                unset($rr);
            }
        } elseif (function_exists('fetchTargetSalesSheetDataPhp')) {
            $ts26 = fetchTargetSalesSheetDataPhp($forceSync);
            $rosterRaw = ($ts26 && !empty($ts26['roster'])) ? $ts26['roster'] : [];
            if ($monthParam >= 1 && $monthParam <= 12) {
                foreach ($rosterRaw as &$rr) {
                    $mData = $rr['months'][$monthParam] ?? ['target' => 0, 'actual' => 0];
                    $rr['target_do_year'] = intval($mData['target'] ?? 0);
                    $rr['real_do_year'] = intval($mData['actual'] ?? 0);
                }
                unset($rr);
            }
        }

        $aliasMap = [
            'egy' => 'regyawankurnia', 'regy' => 'regyawankurnia',
            'rahma' => 'rahmawati', 'fanny' => 'fanipermani', 'fia' => 'nofianurifah',
            'topik' => 'topikhidayat', 'fadil' => 'muhammadfadilfahmirustandi',
            'fadhil' => 'fadhilmuhammad', 'rizki' => 'rizkirismawan',
            'galih' => 'galihharistianto', 'kharisma' => 'kharismagalihputra',
            'reza' => 'rezapahleviputrapribadi', 'erick' => 'erickjanuarlisapaly',
            'jajang' => 'jajangnurjaman', 'yani' => 'yaniandriyani',
            'indah' => 'indahpitaloka', 'yeni' => 'yeni', 'deri' => 'derinursandi',
            'andri' => 'andrijayalaksana', 'ardian' => 'ardianpurnama',
            'dadi' => 'dadisobari', 'deno' => 'deno', 'deni' => 'denialfian',
            'wendi' => 'wendikandayan', 'rizal' => 'rizalsaepulrohman',
            'isna' => 'isnanurhayati', 'nova' => 'novakhairunnisasumarna',
            'shovia' => 'shoviasyafany'
        ];

        $salesMap = [];
        foreach ($rosterRaw as $r) {
            $norm = $r['norm'] ?? '';
            if (!$norm) continue;
            $salesMap[$norm] = [
                'nama' => $r['nama'],
                'norm' => $norm,
                'spv' => $r['spv'] ?? 'Pak Ryan',
                'category' => $r['category'] ?? '',
                'is_resigned' => !empty($r['is_resigned']),
                'target_do' => intval($r['target_do_year'] ?? 0),
                'actual_do' => intval($r['real_do_year'] ?? 0),
                'tco_omzet' => 0,
                'tco_count' => 0,
                'olx_appraisals' => 0,
                'olx_deals' => 0,
                'olx_value' => 0,
                'prospek_total' => 0,
                'prospek_hot' => 0
            ];
        }

        $resolveNorm = function($rawName) use (&$salesMap, $aliasMap) {
            $c = strtolower(trim(preg_replace('/^(sales|sa)\s+/i', '', (string)$rawName)));
            $nk = preg_replace('/[^a-z0-9]/', '', $c);
            if ($nk === '') return null;
            if (isset($salesMap[$nk])) return $nk;
            $first = explode(' ', preg_replace('/[^a-z0-9 ]/', '', $c))[0] ?? '';
            if ($first && isset($aliasMap[$first]) && isset($salesMap[$aliasMap[$first]])) return $aliasMap[$first];
            if (strlen($nk) >= 4) {
                foreach ($salesMap as $k => $_) {
                    if (strpos($k, $nk) !== false || strpos($nk, $k) !== false) return $k;
                }
            }
            return null;
        };

        // 2. TCO, OLX, Prospek for 2026
        if ($yearParam === 2026 && function_exists('parseTargetSalesCsvPhp')) {
            $tcoCsv = $fetchCsvTeam('https://docs.google.com/spreadsheets/d/1fvam5FfR1AIKKmv68RGf0dKy2lNpUv-dWc7sbqAe4k4/export?format=csv&gid=1567103840', 'cache_tco_master_1567103840.csv', 120);
            if ($tcoCsv) {
                $rows = parseTargetSalesCsvPhp($tcoCsv);
                $hdrIdx = -1;
                foreach ($rows as $idx => $r) {
                    $lineStr = implode(' ', $r);
                    if ((stripos($lineStr, 'NAMA SALES') !== false || stripos($lineStr, 'NAMA_SALES') !== false) &&
                        (stripos($lineStr, 'NAMA CUST') !== false || stripos($lineStr, 'NAMA_CUST') !== false)) { $hdrIdx = $idx; break; }
                }
                if ($hdrIdx >= 0) {
                    $tHdr = array_map('strtoupper', $rows[$hdrIdx]);
                    $iBulan = array_search('BULAN', $tHdr);
                    if ($iBulan === false) $iBulan = 2;
                    for ($i = $hdrIdx + 1; $i < count($rows); $i++) {
                        $r = $rows[$i];
                        if ($monthParam >= 1 && !$matchesMonthStr($r[$iBulan] ?? '')) continue;
                        $k = $resolveNorm($r[4] ?? '');
                        if (!$k) continue;
                        $price = intval(preg_replace('/[^\d]/', '', (string)($r[8] ?? '0')));
                        $salesMap[$k]['tco_omzet'] += $price;
                        $salesMap[$k]['tco_count']++;
                    }
                }
            }

            $olx1 = $fetchCsvTeam('https://docs.google.com/spreadsheets/d/1fvam5FfR1AIKKmv68RGf0dKy2lNpUv-dWc7sbqAe4k4/export?format=csv&gid=1623989443', 'cache_olx_jannov_2026.csv', 180);
            $olx2 = $fetchCsvTeam('https://docs.google.com/spreadsheets/d/1mYMEPVXSJidgDAf7no-k5Nm-yMwhDtLwiWCgKIk88UA/export?format=csv&gid=945597631', 'cache_olx_des_2026.csv', 180);
            $parseOlxTeam = function($csvText, $skipDes, $defM) use (&$salesMap, $resolveNorm, $monthParam, $targetMonthName) {
                if (!$csvText) return;
                $rows = parseTargetSalesCsvPhp($csvText);
                $curM = $defM;
                $colOffset = 0;
                foreach ($rows as $cols) {
                    $rt = implode(' ', $cols);
                    if (preg_match('/(Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember)/i', $rt, $mm)) {
                        if (count(array_filter($cols)) <= 4 || stripos($rt, 'Hasil') !== false) { $curM = ucfirst(strtolower($mm[1])); continue; }
                    }
                    if ($skipDes && $curM === 'Desember') continue;
                    foreach ($cols as $ci => $cv) {
                        if (strcasecmp($cv, 'Sales') === 0 && isset($cols[$ci + 1]) && stripos($cols[$ci + 1], 'Spv') !== false) { $colOffset = $ci; continue 2; }
                    }
                    if (!$curM) continue;
                    if ($monthParam >= 1 && strcasecmp($curM, $targetMonthName) !== 0) continue;
                    $sName = trim((string)($cols[$colOffset] ?? ''));
                    $merk = trim((string)($cols[$colOffset + 2] ?? ''));
                    if ($sName === '' || $merk === '' || preg_match('/^(Sales|Total|Target|Feryanto|ALVIN|Riva)/i', $sName)) continue;
                    $k = $resolveNorm($sName);
                    if (!$k) continue;
                    $hasil = trim((string)($cols[$colOffset + 10] ?? ''));
                    $finalSt = trim((string)($cols[$colOffset + 11] ?? ''));
                    $isDeal = (strcasecmp($hasil, 'deal') === 0 || strcasecmp($finalSt, 'deal') === 0);
                    $harga = intval(preg_replace('/[^\d]/', '', (string)($cols[$colOffset + 6] ?? '0')));
                    $salesMap[$k]['olx_appraisals']++;
                    if ($isDeal) {
                        $salesMap[$k]['olx_deals']++;
                        $salesMap[$k]['olx_value'] += $harga;
                    }
                }
            };
            $parseOlxTeam($olx1, true, null);
            $parseOlxTeam($olx2, false, 'Desember');

            $prosCsv = $fetchCsvTeam('https://docs.google.com/spreadsheets/d/1fvam5FfR1AIKKmv68RGf0dKy2lNpUv-dWc7sbqAe4k4/export?format=csv&gid=1612361470', 'cache_prospek_2026.csv', 180);
            if ($prosCsv) {
                $rows = parseTargetSalesCsvPhp($prosCsv);
                if (count($rows) > 1) {
                    $hdr = array_map('strtolower', $rows[0]);
                    $iSales = array_search('salesperson', $hdr);
                    $iRating = array_search('rating', $hdr);
                    $iDate = false;
                    foreach (['bulan', 'tanggal', 'tgl', 'prospect date', 'date', 'created_at', 'waktu'] as $dk) {
                        $found = array_search($dk, $hdr);
                        if ($found !== false) { $iDate = $found; break; }
                    }
                    for ($i = 1; $i < count($rows); $i++) {
                        $r = $rows[$i];
                        if ($monthParam >= 1 && $iDate !== false && !$matchesMonthStr($r[$iDate] ?? '')) continue;
                        $k = $iSales !== false ? $resolveNorm($r[$iSales] ?? '') : null;
                        if (!$k) continue;
                        $salesMap[$k]['prospek_total']++;
                        if ($iRating !== false && stripos($r[$iRating] ?? '', 'hot') !== false) $salesMap[$k]['prospek_hot']++;
                    }
                }
            }
        }

        // Filter by SPV if requested (SPV role sees only own team)
        $spvFilterNorm = strtolower(str_replace(['pak ', 'bu ', 'tim '], '', $spvFilter));
        $filtered = [];
        $spvTeams = [];
        $sum = ['target_do' => 0, 'actual_do' => 0, 'tco_omzet' => 0, 'tco_count' => 0, 'olx_appraisals' => 0, 'olx_deals' => 0, 'olx_value' => 0, 'prospek_total' => 0, 'prospek_hot' => 0];

        foreach ($salesMap as $s) {
            if ($spvFilterNorm !== '' && $spvFilterNorm !== 'semua' && $spvFilterNorm !== 'all' && $spvFilterNorm !== 'master') {
                $sSpvNorm = strtolower(str_replace(['pak ', 'bu ', 'tim '], '', $s['spv']));
                if (strpos($sSpvNorm, $spvFilterNorm) === false && strpos($spvFilterNorm, $sSpvNorm) === false) continue;
            }
            $s['gap_do'] = $s['actual_do'] - $s['target_do'];
            $s['pct_do'] = $s['target_do'] > 0 ? round(($s['actual_do'] / $s['target_do']) * 100, 1) : 0;
            $s['achieved'] = ($s['target_do'] > 0 && $s['actual_do'] >= $s['target_do']);
            $filtered[] = $s;

            $spvK = $s['spv'];
            if (!isset($spvTeams[$spvK])) {
                $spvTeams[$spvK] = ['spv' => $spvK, 'target_do' => 0, 'actual_do' => 0, 'tco_omzet' => 0, 'olx_deals' => 0, 'olx_appraisals' => 0, 'prospek_total' => 0, 'sales_count' => 0];
            }
            $spvTeams[$spvK]['target_do'] += $s['target_do'];
            $spvTeams[$spvK]['actual_do'] += $s['actual_do'];
            $spvTeams[$spvK]['tco_omzet'] += $s['tco_omzet'];
            $spvTeams[$spvK]['olx_deals'] += $s['olx_deals'];
            $spvTeams[$spvK]['olx_appraisals'] += $s['olx_appraisals'];
            $spvTeams[$spvK]['prospek_total'] += $s['prospek_total'];
            $spvTeams[$spvK]['sales_count']++;

            foreach ($sum as $sk => $_) { $sum[$sk] += $s[$sk]; }
        }

        $sum['gap_do'] = $sum['actual_do'] - $sum['target_do'];
        $sum['pct_do'] = $sum['target_do'] > 0 ? round(($sum['actual_do'] / $sum['target_do']) * 100, 1) : 0;
        $sum['achieved'] = ($sum['target_do'] > 0 && $sum['actual_do'] >= $sum['target_do']);

        $spvList = [];
        foreach ($spvTeams as $t) {
            $t['gap_do'] = $t['actual_do'] - $t['target_do'];
            $t['pct_do'] = $t['target_do'] > 0 ? round(($t['actual_do'] / $t['target_do']) * 100, 1) : 0;
            $t['achieved'] = ($t['target_do'] > 0 && $t['actual_do'] >= $t['target_do']);
            $spvList[] = $t;
        }

        echo json_encode([
            'status' => 'success',
            'year' => $yearParam,
            'month' => $monthParam,
            'summary' => $sum,
            'spv_teams' => $spvList,
            'sales_list' => $filtered
        ]);
        exit();
    }

    if (isset($_GET['action']) && $_GET['action'] === 'pencapaian_sales_2026') {
        $namaParam = trim((string)($_GET['nama'] ?? ''));
        $unameParam = trim((string)($_GET['username'] ?? ''));
        $yearParam = intval($_GET['tahun'] ?? 2026);
        if ($yearParam < 2024 || $yearParam > 2030) $yearParam = 2026;
        $forceSync = (isset($_GET['sync']) && $_GET['sync'] === '1');

        if (file_exists(__DIR__ . '/sheet_target_sales_helper.php')) {
            require_once __DIR__ . '/sheet_target_sales_helper.php';
        }

        $fetchCsvCached = function($url, $cacheName, $ttl = 180) use ($forceSync) {
            $cacheFile = __DIR__ . '/../storage/' . $cacheName;
            if (!$forceSync && file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $ttl) {
                $txt = @file_get_contents($cacheFile);
                if ($txt) return $txt;
            }
            $fetchUrl = $url . ($forceSync ? (strpos($url, '?') !== false ? '&' : '?') . '_t=' . time() : '');
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $fetchUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_USERAGENT => 'Mozilla/5.0',
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 10
            ]);
            $csv = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            if ($code === 200 && !empty($csv) && stripos($csv, '<!doctype') === false && stripos($csv, '<html') === false) {
                if (!is_dir(dirname($cacheFile))) @mkdir(dirname($cacheFile), 0777, true);
                @file_put_contents($cacheFile, $csv);
                return $csv;
            }
            return file_exists($cacheFile) ? (@file_get_contents($cacheFile) ?: '') : '';
        };

        // Build match tokens for this salesperson (e.g., "REGYAWAN KURNIA" + "egy")
        $aliasMap = [
            'egy' => ['regyawan', 'egy', 'regy'],
            'regyawan' => ['regyawan', 'egy', 'regy'],
            'rahma' => ['rahmawati', 'rahma'],
            'fanny' => ['fani', 'fanny'],
            'fia' => ['nofia', 'fia'],
            'topik' => ['topik'],
            'fadil' => ['fadil', 'fadhil'],
            'rizki' => ['rizki', 'rizky'],
            'galih' => ['galih'],
            'reza' => ['reza'],
            'erick' => ['erick'],
            'jajang' => ['jajang'],
            'yani' => ['yani'],
            'indah' => ['indah'],
            'yeni' => ['yeni'],
            'deri' => ['deri'],
            'andri' => ['andri'],
            'ardian' => ['ardian'],
            'dadi' => ['dadi'],
            'deno' => ['deno'],
            'deni' => ['deni'],
            'wendi' => ['wendi', 'wendy'],
            'rizal' => ['rizal'],
            'isna' => ['isna'],
            'nova' => ['nova'],
            'shovia' => ['shovia']
        ];
        $rawTokens = array_filter([
            strtolower(trim($namaParam)),
            strtolower(trim($unameParam))
        ]);
        $matchTokens = [];
        foreach ($rawTokens as $rt) {
            $first = explode(' ', preg_replace('/[^a-z0-9 ]/', '', $rt))[0] ?? '';
            if ($first && strlen($first) >= 3) $matchTokens[] = $first;
            if (isset($aliasMap[$first])) {
                foreach ($aliasMap[$first] as $al) $matchTokens[] = $al;
            }
        }
        $matchTokens = array_values(array_unique(array_filter($matchTokens)));
        $matchesSales = function($candidate) use ($matchTokens, $namaParam) {
            $c = strtolower(trim((string)$candidate));
            if ($c === '') return false;
            $cClean = preg_replace('/^(sales|sa)\s+/i', '', $c);
            if ($namaParam !== '' && strtolower(trim($namaParam)) === $c) return true;
            foreach ($matchTokens as $tk) {
                if (preg_match('/\b' . preg_quote($tk, '/') . '\b/i', $cClean)) return true;
                if (strpos($cClean, $tk) !== false && strlen($tk) >= 4) return true;
            }
            return false;
        };

        // 1. Target & Actual DO (2026 vs 2027)
        $do2026 = ['target' => 0, 'actual' => 0, 'gap' => 0, 'pct' => 0, 'achieved' => false, 'months' => []];
        if ($yearParam >= 2027) {
            if (function_exists('fetchTargetSales2027SheetDataPhp')) {
                $ts27 = fetchTargetSales2027SheetDataPhp($forceSync);
                if ($ts27 && !empty($ts27['roster'])) {
                    foreach ($ts27['roster'] as $r) {
                        if ($matchesSales($r['nama'])) {
                            $t = intval($r['target_do_year'] ?? 0);
                            $months27 = $r['months'] ?? [];
                            $actTotal27 = 0;
                            if ($conn && !$conn->connect_error) {
                                $qAcc = $conn->query("SELECT id, nama_lengkap, username FROM sales_accounts");
                                $sid = 0;
                                if ($qAcc) {
                                    while ($ar = $qAcc->fetch_assoc()) {
                                        if ($matchesSales($ar['nama_lengkap'] ?? '') || $matchesSales($ar['username'] ?? '')) {
                                            $sid = intval($ar['id']);
                                            break;
                                        }
                                    }
                                }
                                if ($sid > 0) {
                                    $qDb = $conn->query("SELECT periode_bulan, realisasi_do FROM target_do_bulanan WHERE sales_account_id = $sid AND periode_tahun = $yearParam");
                                    if ($qDb) {
                                        while ($dr = $qDb->fetch_assoc()) {
                                            $bm = intval($dr['periode_bulan']);
                                            $ba = intval($dr['realisasi_do']);
                                            if ($bm >= 1 && $bm <= 12) {
                                                $months27[$bm]['actual'] = $ba;
                                                $actTotal27 += $ba;
                                            }
                                        }
                                    }
                                }
                            }
                            $do2026 = [
                                'nama_sheet' => $r['nama'],
                                'spv' => $r['spv'],
                                'category' => $r['category'],
                                'target' => $t,
                                'actual' => $actTotal27,
                                'gap' => $actTotal27 - $t,
                                'pct' => $t > 0 ? round(($actTotal27 / $t) * 100, 1) : 0,
                                'achieved' => ($t > 0 && $actTotal27 >= $t),
                                'months' => $months27
                            ];
                            break;
                        }
                    }
                }
            }
            echo json_encode([
                'status' => 'success',
                'year' => $yearParam,
                'do_2026' => $do2026,
                'do_models' => [],
                'do_payment' => ['credit' => 0, 'cash' => 0],
                'tco_2026' => ['total_omzet' => 0, 'tco_omzet' => 0, 'merch_omzet' => 0, 'bundling_omzet' => 0, 'count' => 0, 'items' => []],
                'olx_2026' => ['appraisals' => 0, 'deals' => 0, 'win_rate' => 0, 'deal_value' => 0, 'items' => []],
                'prospek_2026' => ['total' => 0, 'hot' => 0, 'spk' => 0]
            ]);
            exit();
        }

        if (function_exists('fetchTargetSalesSheetDataPhp')) {
            $ts26 = fetchTargetSalesSheetDataPhp($forceSync);
            if ($ts26 && !empty($ts26['roster'])) {
                foreach ($ts26['roster'] as $r) {
                    if ($matchesSales($r['nama'])) {
                        $t = intval($r['target_do_year'] ?? 0);
                        $a = intval($r['real_do_year'] ?? 0);
                        $do2026 = [
                            'nama_sheet' => $r['nama'],
                            'spv' => $r['spv'],
                            'category' => $r['category'],
                            'target' => $t,
                            'actual' => $a,
                            'gap' => $a - $t,
                            'pct' => $t > 0 ? round(($a / $t) * 100, 1) : 0,
                            'achieved' => ($t > 0 && $a >= $t),
                            'months' => $r['months'] ?? []
                        ];
                        break;
                    }
                }
            }
        }

        // 2. DO Models & Payment Mix 2026 (gid=0)
        $doModels = [];
        $doCash = 0;
        $doCredit = 0;
        $doCsv = $fetchCsvCached('https://docs.google.com/spreadsheets/d/1fvam5FfR1AIKKmv68RGf0dKy2lNpUv-dWc7sbqAe4k4/export?format=csv&gid=0', 'cache_do_2026.csv', 300);
        if ($doCsv && function_exists('parseTargetSalesCsvPhp')) {
            $rows = parseTargetSalesCsvPhp($doCsv);
            if (count($rows) > 1) {
                $hdr = array_map('strtolower', $rows[0]);
                $iSales = array_search('sales person', $hdr);
                if ($iSales === false) {
                    foreach ($hdr as $hi => $hv) { if (strpos($hv, 'sales') !== false) { $iSales = $hi; break; } }
                }
                $iModel = array_search('model1', $hdr);
                if ($iModel === false) $iModel = array_search('model2', $hdr);
                $iMop = array_search('method of payment', $hdr);
                for ($i = 1; $i < count($rows); $i++) {
                    $r = $rows[$i];
                    if ($iSales === false || !$matchesSales($r[$iSales] ?? '')) continue;
                    $mdl = trim((string)($r[$iModel !== false ? $iModel : 8] ?? 'LAINNYA'));
                    if ($mdl === '') $mdl = 'LAINNYA';
                    $doModels[$mdl] = ($doModels[$mdl] ?? 0) + 1;
                    $mop = strtoupper(trim((string)($r[$iMop !== false ? $iMop : 12] ?? '')));
                    if (strpos($mop, 'KREDIT') !== false || strpos($mop, 'LEAS') !== false) $doCredit++;
                    else $doCash++;
                }
            }
        }
        arsort($doModels);

        // 3. TCO & Merchandise 2026 (Primary: gid=1567103840 in Master Sales, fallback: 1hUMkGPt...)
        $tcoSummary = ['total_omzet' => 0, 'tco_omzet' => 0, 'merch_omzet' => 0, 'bundling_omzet' => 0, 'count' => 0, 'items' => []];
        $tcoCsv = $fetchCsvCached('https://docs.google.com/spreadsheets/d/1fvam5FfR1AIKKmv68RGf0dKy2lNpUv-dWc7sbqAe4k4/export?format=csv&gid=1567103840', 'cache_tco_master_1567103840.csv', 60);
        if (!$tcoCsv) {
            $tcoCsv = $fetchCsvCached('https://docs.google.com/spreadsheets/d/1hUMkGPtJUUdKKV8ZaIsKDldFhIZz0wmCA1f1ghg6U78/export?format=csv&gid=0', 'cache_tco_2026.csv', 60);
        }
        if ($tcoCsv && function_exists('parseTargetSalesCsvPhp')) {
            $rows = parseTargetSalesCsvPhp($tcoCsv);
            $hdrIdx = -1;
            foreach ($rows as $idx => $r) {
                $lineStr = implode(' ', $r);
                if ((stripos($lineStr, 'NAMA SALES') !== false || stripos($lineStr, 'NAMA_SALES') !== false) &&
                    (stripos($lineStr, 'NAMA CUST') !== false || stripos($lineStr, 'NAMA_CUST') !== false)) {
                    $hdrIdx = $idx;
                    break;
                }
            }
            if ($hdrIdx >= 0) {
                $tHdr = array_map('strtoupper', $rows[$hdrIdx]);
                $iBulan = array_search('BULAN', $tHdr);
                if ($iBulan === false) $iBulan = 1;
                for ($i = $hdrIdx + 1; $i < count($rows); $i++) {
                    $r = $rows[$i];
                    $salesCol = $r[4] ?? '';
                    if (!$matchesSales($salesCol)) continue;
                    $price = intval(preg_replace('/[^\d]/', '', (string)($r[8] ?? '0')));
                    $type = strtoupper(trim((string)($r[6] ?? 'TCO')));
                    $tcoSummary['total_omzet'] += $price;
                    $tcoSummary['count']++;
                    if (strpos($type, 'MERCH') !== false) $tcoSummary['merch_omzet'] += $price;
                    elseif (strpos($type, 'BUNDL') !== false) $tcoSummary['bundling_omzet'] += $price;
                    else $tcoSummary['tco_omzet'] += $price;
                    $tcoSummary['items'][] = [
                        'bulan' => $r[$iBulan] ?? '-',
                        'customer' => $r[3] ?? '-',
                        'part' => $r[5] ?? '-',
                        'type' => $type,
                        'harga' => $price,
                        'status' => $r[9] ?? '-'
                    ];
                }
            }
        }

        // 4. OLX Trade-In 2026 (Jan-Nov + Des)
        $olxSummary = ['appraisals' => 0, 'deals' => 0, 'win_rate' => 0, 'deal_value' => 0, 'items' => []];
        $olxCsv1 = $fetchCsvCached('https://docs.google.com/spreadsheets/d/1fvam5FfR1AIKKmv68RGf0dKy2lNpUv-dWc7sbqAe4k4/export?format=csv&gid=1623989443', 'cache_olx_jannov_2026.csv', 300);
        $olxCsv2 = $fetchCsvCached('https://docs.google.com/spreadsheets/d/1mYMEPVXSJidgDAf7no-k5Nm-yMwhDtLwiWCgKIk88UA/export?format=csv&gid=945597631', 'cache_olx_des_2026.csv', 300);
        $parseOlxBlock = function($csvText, $skipDes, $defaultMonth) use (&$olxSummary, $matchesSales) {
            if (!$csvText || !function_exists('parseTargetSalesCsvPhp')) return;
            $rows = parseTargetSalesCsvPhp($csvText);
            $curMonth = $defaultMonth;
            $colOffset = 0;
            foreach ($rows as $cols) {
                $rowText = implode(' ', $cols);
                if (preg_match('/(Januari|Februari|Maret|April|Mei|Juni|Juli|Agustus|September|Oktober|November|Desember)/i', $rowText, $mm)) {
                    $nonEmpty = count(array_filter($cols, function($v){ return $v !== ''; }));
                    if ($nonEmpty <= 4 || stripos($rowText, 'Hasil') !== false) {
                        $curMonth = ucfirst(strtolower($mm[1]));
                        continue;
                    }
                }
                if ($skipDes && $curMonth === 'Desember') continue;
                foreach ($cols as $ci => $cv) {
                    if (strcasecmp($cv, 'Sales') === 0 && isset($cols[$ci + 1]) && stripos($cols[$ci + 1], 'Spv') !== false) {
                        $colOffset = $ci;
                        continue 2;
                    }
                }
                if (!$curMonth) continue;
                $sName = trim((string)($cols[$colOffset] ?? ''));
                $merk = trim((string)($cols[$colOffset + 2] ?? ''));
                if ($sName === '' || $merk === '' || preg_match('/^(Sales|Total|Target|Feryanto|ALVIN|Riva)/i', $sName)) continue;
                if (!$matchesSales($sName)) continue;
                $hasil = trim((string)($cols[$colOffset + 10] ?? ''));
                $finalSt = trim((string)($cols[$colOffset + 11] ?? ''));
                $isDeal = (strcasecmp($hasil, 'deal') === 0 || strcasecmp($finalSt, 'deal') === 0);
                $harga = intval(preg_replace('/[^\d]/', '', (string)($cols[$colOffset + 6] ?? '0')));
                $olxSummary['appraisals']++;
                if ($isDeal) {
                    $olxSummary['deals']++;
                    $olxSummary['deal_value'] += $harga;
                }
                $olxSummary['items'][] = [
                    'bulan' => $curMonth,
                    'merk' => $merk,
                    'type' => $cols[$colOffset + 3] ?? '',
                    'tahun' => $cols[$colOffset + 4] ?? '',
                    'harga' => $harga,
                    'status' => $isDeal ? 'DEAL' : ($hasil ?: $finalSt ?: 'Proses')
                ];
            }
        };
        $parseOlxBlock($olxCsv1, true, null);
        $parseOlxBlock($olxCsv2, false, 'Desember');
        $olxSummary['win_rate'] = $olxSummary['appraisals'] > 0 ? round(($olxSummary['deals'] / $olxSummary['appraisals']) * 100, 1) : 0;

        // 5. Prospek 2026 (gid=1612361470)
        $prospekSummary = ['total' => 0, 'hot' => 0, 'spk' => 0];
        $prosCsv = $fetchCsvCached('https://docs.google.com/spreadsheets/d/1fvam5FfR1AIKKmv68RGf0dKy2lNpUv-dWc7sbqAe4k4/export?format=csv&gid=1612361470', 'cache_prospek_2026.csv', 300);
        if ($prosCsv && function_exists('parseTargetSalesCsvPhp')) {
            $rows = parseTargetSalesCsvPhp($prosCsv);
            if (count($rows) > 1) {
                $hdr = array_map('strtolower', $rows[0]);
                $iSales = array_search('salesperson', $hdr);
                $iRating = array_search('rating', $hdr);
                $iStatus = array_search('status reason', $hdr);
                for ($i = 1; $i < count($rows); $i++) {
                    $r = $rows[$i];
                    if ($iSales === false || !$matchesSales($r[$iSales] ?? '')) continue;
                    $prospekSummary['total']++;
                    if ($iRating !== false && stripos($r[$iRating] ?? '', 'hot') !== false) $prospekSummary['hot']++;
                    if ($iStatus !== false && stripos($r[$iStatus] ?? '', 'spk') !== false) $prospekSummary['spk']++;
                }
            }
        }

        echo json_encode([
            'status' => 'success',
            'year' => 2026,
            'do_2026' => $do2026,
            'do_models' => $doModels,
            'do_payment' => ['credit' => $doCredit, 'cash' => $doCash],
            'tco_2026' => $tcoSummary,
            'olx_2026' => $olxSummary,
            'prospek_2026' => $prospekSummary
        ]);
        exit();
    }

    if (isset($_GET['action']) && $_GET['action'] === 'rekap_2026') {
        $spvFilter = isset($_GET['spv']) ? trim((string)$_GET['spv']) : '';
        $namaFilter = isset($_GET['nama']) ? trim((string)$_GET['nama']) : '';
        $forceSync = (isset($_GET['sync']) && $_GET['sync'] === '1');

        $sheetData26 = null;
        if (file_exists(__DIR__ . '/sheet_target_sales_helper.php')) {
            require_once __DIR__ . '/sheet_target_sales_helper.php';
            if (function_exists('fetchTargetSalesSheetDataPhp')) {
                $sheetData26 = fetchTargetSalesSheetDataPhp($forceSync);
            }
        }

        $rosterAll = ($sheetData26 && !empty($sheetData26['roster'])) ? $sheetData26['roster'] : [];
        $spvTeams = [];
        $cabangTgt = 0;
        $cabangAct = 0;
        $filteredRoster = [];
        $myRecord = null;

        $spvFilterNorm = strtolower(str_replace(['pak ', 'bu ', 'tim '], '', $spvFilter));
        $namaFilterNorm = function_exists('normSalesKey') ? normSalesKey($namaFilter) : preg_replace('/[^a-z0-9]/', '', strtolower($namaFilter));

        foreach ($rosterAll as $row) {
            $tgt = intval($row['target_do_year'] ?? 0);
            $act = intval($row['real_do_year'] ?? 0);
            $gap = $act - $tgt;
            $pct = $tgt > 0 ? round(($act / $tgt) * 100, 1) : ($act > 0 ? 100.0 : 0.0);
            $achieved = ($tgt > 0 && $act >= $tgt);
            $spvName = $row['spv'] ?? 'Pak Ryan';

            $cabangTgt += $tgt;
            $cabangAct += $act;

            if (!isset($spvTeams[$spvName])) {
                $spvTeams[$spvName] = [
                    'spv' => $spvName,
                    'target_2026' => 0,
                    'actual_2026' => 0,
                    'sales_count' => 0,
                    'achieved_sales_count' => 0
                ];
            }
            $spvTeams[$spvName]['target_2026'] += $tgt;
            $spvTeams[$spvName]['actual_2026'] += $act;
            $spvTeams[$spvName]['sales_count']++;
            if ($achieved) $spvTeams[$spvName]['achieved_sales_count']++;

            $entry = [
                'nama' => $row['nama'],
                'norm' => $row['norm'],
                'spv' => $spvName,
                'category' => $row['category'] ?? '',
                'is_resigned' => !empty($row['is_resigned']),
                'target_2026' => $tgt,
                'actual_2026' => $act,
                'gap_2026' => $gap,
                'pct_2026' => $pct,
                'achieved' => $achieved,
                'months' => $row['months'] ?? []
            ];

            if ($namaFilterNorm !== '' && $row['norm'] === $namaFilterNorm) {
                $myRecord = $entry;
            }

            if ($spvFilterNorm !== '' && $spvFilterNorm !== 'semua' && $spvFilterNorm !== 'all' && $spvFilterNorm !== 'master') {
                $rowSpvNorm = strtolower(str_replace(['pak ', 'bu ', 'tim '], '', $spvName));
                if (strpos($rowSpvNorm, $spvFilterNorm) === false && strpos($spvFilterNorm, $rowSpvNorm) === false) {
                    continue;
                }
            }
            $filteredRoster[] = $entry;
        }

        $spvList = [];
        foreach ($spvTeams as $t) {
            $tGap = $t['actual_2026'] - $t['target_2026'];
            $tPct = $t['target_2026'] > 0 ? round(($t['actual_2026'] / $t['target_2026']) * 100, 1) : 0.0;
            $t['gap_2026'] = $tGap;
            $t['pct_2026'] = $tPct;
            $t['achieved'] = ($t['target_2026'] > 0 && $t['actual_2026'] >= $t['target_2026']);
            $spvList[] = $t;
        }

        $cabangGap = $cabangAct - $cabangTgt;
        $cabangPct = $cabangTgt > 0 ? round(($cabangAct / $cabangTgt) * 100, 1) : 0.0;

        echo json_encode([
            'status' => 'success',
            'year' => 2026,
            'cabang' => [
                'target_2026' => $cabangTgt,
                'actual_2026' => $cabangAct,
                'gap_2026' => $cabangGap,
                'pct_2026' => $cabangPct,
                'achieved' => ($cabangTgt > 0 && $cabangAct >= $cabangTgt)
            ],
            'spv_teams' => $spvList,
            'my_2026' => $myRecord,
            'roster' => $filteredRoster
        ]);
        exit();
    }

    $spv = isset($_GET['spv']) ? $conn->real_escape_string(trim($_GET['spv'])) : '';
    $current_month = isset($_GET['bulan']) ? intval($_GET['bulan']) : intval(date('n'));
    if ($current_month < 1 || $current_month > 12) {
        $current_month = intval(date('n'));
    }
    $current_year = date('Y');
    $nama_bulan_list = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $periode_str = $nama_bulan_list[$current_month] . " " . $current_year;

    // Sinkronisasi daftar wiraniaga & DO dari Google Sheet "Target  Sales" (gid=1262824378)
    $sheetData = null;
    $sheetData2027 = null;
    $decDailyData = null;
    if (file_exists(__DIR__ . '/sheet_target_sales_helper.php')) {
        require_once __DIR__ . '/sheet_target_sales_helper.php';
        $forceSync = (isset($_GET['sync']) && $_GET['sync'] === '1');
        $sheetData = syncSalesAccountsFromTargetSheet($conn, $forceSync);
        if (intval($current_year) >= 2027 && function_exists('fetchTargetSales2027SheetDataPhp')) {
            $sheetData2027 = fetchTargetSales2027SheetDataPhp($forceSync);
        } elseif ($current_month === 12 && function_exists('fetchDecemberDailySpkDoPhp')) {
            $decDailyData = fetchDecemberDailySpkDoPhp($forceSync);
        }
    }

    // Sales Consultants Query - Strictly select Active Sales from Spreadsheet Roster
    $where_clause = "WHERE is_active = 1";
    if (!empty($spv) && strtolower($spv) !== 'semua' && strtolower($spv) !== 'all' && strtolower($spv) !== 'master') {
        $spv_lower = strtolower($spv);
        if ($spv_lower === 'rahma' || $spv_lower === 'bu rahma') {
            $where_clause .= " AND (nama_spv = 'Pak Ryan' AND (coaching_mentor = 'Bu Rahma' OR username IN ('fia','isna','neo','firzi','tian','dean','nuno','rahma')))";
        } elseif ($spv_lower === 'ryan_direct' || $spv_lower === 'pak ryan direct') {
            $where_clause .= " AND (nama_spv = 'Pak Ryan') AND (coaching_mentor IS NULL OR coaching_mentor = '' OR coaching_mentor != 'Bu Rahma') AND username NOT IN ('fia','isna','neo','firzi','tian','dean','nuno','rahma')";
        } elseif ($spv_lower === 'ryan' || $spv_lower === 'pak ryan') {
            $where_clause .= " AND (nama_spv = 'Pak Ryan' OR nama_spv LIKE '%Ryan%')";
        } else {
            $spv_clean = str_replace(['Pak ', 'Bu '], '', $spv);
            $where_clause .= " AND (nama_spv = '$spv' OR nama_spv LIKE '%$spv_clean%')";
        }
    }

    $whiteboard_targets = [
        // Tim Pak Alvin
        'indah'      => ['target_spk' => 5, 'target_do' => 5],
        'dadi'       => ['target_spk' => 3, 'target_do' => 3],
        'topik'      => ['target_spk' => 3, 'target_do' => 3],
        'taufik'     => ['target_spk' => 3, 'target_do' => 3],
        'andri'      => ['target_spk' => 5, 'target_do' => 5],
        'abdian'     => ['target_spk' => 4, 'target_do' => 4],
        'ardian'     => ['target_spk' => 4, 'target_do' => 4],
        'fadhil'     => ['target_spk' => 3, 'target_do' => 3],
        'fadil'      => ['target_spk' => 3, 'target_do' => 3],
        'rizky'      => ['target_spk' => 5, 'target_do' => 5],
        'rizki'      => ['target_spk' => 5, 'target_do' => 5],
        'udu'        => ['target_spk' => 2, 'target_do' => 2],
        'udil'       => ['target_spk' => 2, 'target_do' => 2],
        'fadhil muhammad' => ['target_spk' => 2, 'target_do' => 2],
        'yeni'       => ['target_spk' => 5, 'target_do' => 5],
        'yenni'      => ['target_spk' => 5, 'target_do' => 5],
        'nova'       => ['target_spk' => 3, 'target_do' => 3],
        'deri'       => ['target_spk' => 5, 'target_do' => 5],
        'dery'       => ['target_spk' => 5, 'target_do' => 5],
        'rico'       => ['target_spk' => 3, 'target_do' => 3],
        'cici'       => ['target_spk' => 3, 'target_do' => 3],
        'aldo'       => ['target_spk' => 2, 'target_do' => 2],
        'erlan'      => ['target_spk' => 2, 'target_do' => 2],
        'intan'      => ['target_spk' => 2, 'target_do' => 2],
        'ahmad'      => ['target_spk' => 2, 'target_do' => 2],
        'kurnia'     => ['target_spk' => 2, 'target_do' => 2],
        'thia'       => ['target_spk' => 2, 'target_do' => 2],
        'luvita'     => ['target_spk' => 2, 'target_do' => 2],
        'david'      => ['target_spk' => 1, 'target_do' => 1],
        'maha'       => ['target_spk' => 1, 'target_do' => 1],
        // Tim Pak Ryan
        'egy'        => ['target_spk' => 7, 'target_do' => 7],
        'reza'       => ['target_spk' => 3, 'target_do' => 3],
        'erick'      => ['target_spk' => 5, 'target_do' => 5],
        'erik'       => ['target_spk' => 5, 'target_do' => 5],
        'denia'      => ['target_spk' => 4, 'target_do' => 4],
        'yani'       => ['target_spk' => 3, 'target_do' => 3],
        'deno'       => ['target_spk' => 3, 'target_do' => 3],
        'jajang'     => ['target_spk' => 5, 'target_do' => 5],
        'galih_ryan' => ['target_spk' => 3, 'target_do' => 3],
        'fanny'      => ['target_spk' => 3, 'target_do' => 3],
        'fani'       => ['target_spk' => 3, 'target_do' => 3],
        'dadan'      => ['target_spk' => 3, 'target_do' => 2],
        'juarna'     => ['target_spk' => 3, 'target_do' => 3],
        'wendy'      => ['target_spk' => 3, 'target_do' => 3],
        'agus'       => ['target_spk' => 3, 'target_do' => 3],
        'hadi'       => ['target_spk' => 2, 'target_do' => 1],
        'hady'       => ['target_spk' => 2, 'target_do' => 1],
        'tama'       => ['target_spk' => 2, 'target_do' => 1],
        'denis'      => ['target_spk' => 3, 'target_do' => 2],
        'igo'        => ['target_spk' => 2, 'target_do' => 2],
        // Tim Pak Riva
        'galih_riva' => ['target_spk' => 5, 'target_do' => 4],
        'giyono'     => ['target_spk' => 6, 'target_do' => 5],
        'giono'      => ['target_spk' => 6, 'target_do' => 5],
        'reny'       => ['target_spk' => 0, 'target_do' => 0],
        'reni'       => ['target_spk' => 0, 'target_do' => 0],
        'rizal'      => ['target_spk' => 3, 'target_do' => 3],
        'shovia'     => ['target_spk' => 3, 'target_do' => 2],
        'shovie'     => ['target_spk' => 3, 'target_do' => 2],
        'gugum'      => ['target_spk' => 3, 'target_do' => 2],
        'robby'      => ['target_spk' => 3, 'target_do' => 3],
        'puspa'      => ['target_spk' => 3, 'target_do' => 3],
        'ophie'      => ['target_spk' => 4, 'target_do' => 3],
        // Sub-Tim Bu Rahma
        'fia'        => ['target_spk' => 3, 'target_do' => 3],
        'isna'       => ['target_spk' => 3, 'target_do' => 3],
        'neo'        => ['target_spk' => 3, 'target_do' => 3],
        'dean'       => ['target_spk' => 5, 'target_do' => 2],
        'tian'       => ['target_spk' => 2, 'target_do' => 2],
        'firzi'      => ['target_spk' => 2, 'target_do' => 3],
        'nuno'       => ['target_spk' => 2, 'target_do' => 2],
        'rahma'      => ['target_spk' => 3, 'target_do' => 2],
    ];

    // BATCH PRE-FETCH ALL DATA IN 3 FAST QUERIES (Eliminating N+1 database roundtrips)
    $target_map = [];
    $q_tgt = $conn->query("SELECT id_target_bulanan, sales_account_id, target_spk, target_do, realisasi_spk, realisasi_do, plan_spk, is_manual_target_spk, is_manual_target_do, is_manual_spk, is_manual_do FROM target_do_bulanan WHERE periode_bulan = $current_month");
    if ($q_tgt) {
        while ($t = $q_tgt->fetch_assoc()) {
            $target_map[intval($t['sales_account_id'])] = $t;
        }
    }

    $dyn_map = [];
    $q_dyn = $conn->query("SELECT sales_account_id, SUM(CASE WHEN status != 'Ditolak' THEN 1 ELSE 0 END) as dyn_spk, SUM(CASE WHEN status = 'DO' THEN 1 ELSE 0 END) as dyn_do FROM tabel_spk WHERE (MONTH(created_at) = $current_month OR created_at IS NULL OR created_at = '') GROUP BY sales_account_id");
    if ($q_dyn) {
        while ($d = $q_dyn->fetch_assoc()) {
            $dyn_map[intval($d['sales_account_id'])] = $d;
        }
    }

    $all_eval_map = [];
    $q_all_eval = $conn->query("SELECT sales_account_id, periode_bulan, target_do, realisasi_do, target_spk, realisasi_spk FROM target_do_bulanan");
    if ($q_all_eval) {
        while ($e = $q_all_eval->fetch_assoc()) {
            $sid = intval($e['sales_account_id']);
            $m = intval($e['periode_bulan']);
            $all_eval_map[$sid][$m] = $e;
        }
    }

    $dyn_eval_map = [];
    $q_dyn_eval = $conn->query("SELECT sales_account_id, MONTH(created_at) as m, SUM(CASE WHEN status != 'Ditolak' THEN 1 ELSE 0 END) as dyn_spk, SUM(CASE WHEN status = 'DO' THEN 1 ELSE 0 END) as dyn_do FROM tabel_spk GROUP BY sales_account_id, MONTH(created_at)");
    if ($q_dyn_eval) {
        while ($de = $q_dyn_eval->fetch_assoc()) {
            $sid = intval($de['sales_account_id']);
            $m = intval($de['m'] ?: $current_month);
            $dyn_eval_map[$sid][$m] = $de;
        }
    }

    $q_sales = $conn->query("SELECT id as sales_account_id, username, nama_lengkap as nama_sales, tingkatan, nama_spv, created_at, is_active FROM sales_accounts $where_clause ORDER BY id ASC");

    $data = [];
    if ($q_sales && $q_sales->num_rows > 0) {
        while ($row = $q_sales->fetch_assoc()) {
            $sales_id = intval($row['sales_account_id']);
            $username_clean = strtolower(trim($row['username']));
            $tingkatan = $row['tingkatan'] ?? 'Executive';
            $created_at = $row['created_at'] ?? '2026-01-01';

            // Determine default targets per tingkatan
            $default_tgt_spk = 7;
            $default_tgt_do = 5;
            $default_do_eval = 20;

            if (stripos($tingkatan, 'magang') !== false) {
                $default_tgt_spk = 3;
                $default_tgt_do = 2;
                $default_do_eval = 8;
            } elseif (stripos($tingkatan, 'junior') !== false) {
                $default_tgt_spk = 5;
                $default_tgt_do = 3;
                $default_do_eval = 12;
            } elseif (stripos($tingkatan, 'executive') !== false) {
                $default_tgt_spk = 7;
                $default_tgt_do = 5;
                $default_do_eval = 20;
            } elseif (stripos($tingkatan, 'senior') !== false) {
                $default_tgt_spk = 8;
                $default_tgt_do = 7;
                $default_do_eval = 28;
            }

            if (isset($whiteboard_targets[$username_clean])) {
                $default_tgt_spk = $whiteboard_targets[$username_clean]['target_spk'];
                $default_tgt_do = $whiteboard_targets[$username_clean]['target_do'];
            }

            // Calculate active 4-month evaluation cycle
            $start_m = intval(date('n', strtotime($created_at)));
            if ($start_m < 1 || $start_m > 12) $start_m = 1;

            $cycles = [];
            for ($c = 0; $c < 3; $c++) {
                $cycle = [];
                for ($i = 0; $i < 4; $i++) {
                    $m_val = (($start_m + ($c * 4) + $i - 1) % 12) + 1;
                    $cycle[] = $m_val;
                }
                $cycles[] = $cycle;
            }

            $active_cycle = $cycles[0];
            foreach ($cycles as $cyc) {
                if (in_array($current_month, $cyc)) {
                    $active_cycle = $cyc;
                    break;
                }
            }

            // Read target & realisasi strictly from in-memory batch map
            $t_row = $target_map[$sales_id] ?? null;
            
            $tgt_spk = 0;
            $tgt_do = 0;
            $real_spk = 0;
            $real_do = 0;
            $plan = '';
            $id_tgt = 0;
            $is_manual_spk = 0;
            $is_manual_do = 0;
            $is_manual_target_spk = 0;
            $is_manual_target_do = 0;

            if ($t_row) {
                $tgt_spk = intval($t_row['target_spk']);
                $tgt_do = intval($t_row['target_do']);
                $real_spk = intval($t_row['realisasi_spk']);
                $real_do = intval($t_row['realisasi_do']);
                $plan = $t_row['plan_spk'] ?? '';
                $id_tgt = intval($t_row['id_target_bulanan']);
                $is_manual_spk = intval($t_row['is_manual_spk'] ?? 0);
                $is_manual_do = intval($t_row['is_manual_do'] ?? 0);
                $is_manual_target_spk = intval($t_row['is_manual_target_spk'] ?? 0);
                $is_manual_target_do = intval($t_row['is_manual_target_do'] ?? 0);
            }

            if ($tgt_spk === 0) $tgt_spk = $default_tgt_spk;
            if ($tgt_do === 0) $tgt_do = $default_tgt_do;

            if (empty($is_manual_spk) && $real_spk === 0) {
                $d_row = $dyn_map[$sales_id] ?? null;
                if ($d_row) {
                    $real_spk = max($real_spk, intval($d_row['dyn_spk'] ?? 0));
                    if (empty($is_manual_do) && $real_do === 0) {
                        $real_do = max($real_do, intval($d_row['dyn_do'] ?? 0));
                    }
                }
            }

            // Calculate 4-month evaluation sums from in-memory maps
            $target_do_eval = 0;
            $realisasi_do_eval = 0;
            $target_spk_eval = 0;
            $realisasi_spk_eval = 0;

            foreach ($active_cycle as $m_c) {
                if (isset($all_eval_map[$sales_id][$m_c])) {
                    $e_c = $all_eval_map[$sales_id][$m_c];
                    $target_do_eval += intval($e_c['target_do']);
                    $realisasi_do_eval += intval($e_c['realisasi_do']);
                    $target_spk_eval += intval($e_c['target_spk']);
                    $realisasi_spk_eval += intval($e_c['realisasi_spk']);
                }
                if (isset($dyn_eval_map[$sales_id][$m_c])) {
                    $de_c = $dyn_eval_map[$sales_id][$m_c];
                    $realisasi_spk_eval = max($realisasi_spk_eval, intval($de_c['dyn_spk'] ?? 0));
                    $realisasi_do_eval = max($realisasi_do_eval, intval($de_c['dyn_do'] ?? 0));
                }
            }

            if ($target_do_eval <= 0) {
                $target_do_eval = $default_do_eval;
            }

            $row['target_spk_bulan'] = $tgt_spk;
            $row['target_do_bulan'] = $tgt_do;
            $row['realisasi_spk_bulan'] = $real_spk;
            $row['realisasi_do_bulan'] = $real_do;
            
            $row['target_spk_eval'] = $target_spk_eval > 0 ? $target_spk_eval : ($default_tgt_spk * 4);
            $row['target_do_eval'] = $target_do_eval;
            $row['realisasi_spk_eval'] = $realisasi_spk_eval;
            $row['realisasi_do_eval'] = $realisasi_do_eval;

            $row['is_manual_target_spk'] = $is_manual_spk;
            $row['is_manual_target_do'] = $is_manual_do;

            $row['target_spk'] = $tgt_spk;
            $row['target_do'] = $tgt_do;
            $row['realisasi_spk'] = $real_spk;
            $row['realisasi_do'] = $real_do;
            $row['plan_spk'] = $plan;
            $row['id_target_bulanan'] = $id_tgt;
            $row['periode_label'] = $periode_str;
            $row['is_active'] = intval($row['is_active'] ?? 1);
            $row['status_sales'] = ($row['is_active'] === 1) ? 'Aktif' : 'Alumni / Resign';

            if (intval($current_year) >= 2027 && $sheetData2027 && function_exists('normSalesKey')) {
                $nk = normSalesKey($row['nama_sales'] ?? '');
                if (isset($sheetData2027['by_norm'][$nk])) {
                    $sh27 = $sheetData2027['by_norm'][$nk];
                    $shMonth27 = $sh27['months'][$current_month] ?? ['target' => 0];
                    $mTgt27 = intval($shMonth27['target'] ?? 0);
                    if (empty($is_manual_do)) {
                        $row['target_do_bulan'] = $mTgt27;
                        $row['target_do_eval'] = $mTgt27;
                        $row['target_do'] = $mTgt27;
                    }
                }
            } elseif ($sheetData && function_exists('normSalesKey')) {
                $nk = normSalesKey($row['nama_sales'] ?? '');
                if (isset($sheetData['by_norm'][$nk])) {
                    $sh = $sheetData['by_norm'][$nk];
                    $shMonth = $sh['months'][$current_month] ?? ['target' => 0, 'actual' => 0];
                    $mTgt = intval($shMonth['target'] ?? 0);
                    $mAct = intval($shMonth['actual'] ?? 0);
                    $row['target_do_bulan'] = $mTgt;
                    $row['realisasi_do_bulan'] = $mAct;
                    $row['target_do_eval'] = $mTgt;
                    $row['realisasi_do_eval'] = $mAct;
                    $row['target_do'] = $mTgt;
                    $row['realisasi_do'] = $mAct;
                    $row['join_month_idx'] = $sh['join_month_idx'];
                    $row['join_month_label'] = $sh['join_month_label'];
                }
                if ($current_month === 12 && $decDailyData && isset($decDailyData['by_norm'][$nk])) {
                    $dd = $decDailyData['by_norm'][$nk];
                    $row['target_spk_bulan'] = $dd['tgt_spk'];
                    $row['realisasi_spk_bulan'] = $dd['akt_spk'];
                    $row['target_spk'] = $dd['tgt_spk'];
                    $row['realisasi_spk'] = $dd['akt_spk'];
                    $row['target_do_bulan'] = $dd['tgt_do'];
                    $row['realisasi_do_bulan'] = $dd['akt_do'];
                    $row['target_do_eval'] = $dd['tgt_do'];
                    $row['realisasi_do_eval'] = $dd['akt_do'];
                    $row['target_do'] = $dd['tgt_do'];
                    $row['realisasi_do'] = $dd['akt_do'];
                }
            }

            $data[] = $row;
        }
    }

    // For December (bulan=12), strictly mirror the December sheet roster (names, SPK, DO) per SPV
    if ($current_month === 12 && $decDailyData && !empty($decDailyData['by_norm']) && function_exists('normSalesKey')) {
        $existingByNorm = [];
        foreach ($data as $dRow) {
            $nk0 = normSalesKey($dRow['nama_sales'] ?? '');
            if ($nk0) $existingByNorm[$nk0] = $dRow;
        }
        $decRows = [];
        $idxDec = 1;
        foreach ($decDailyData['by_norm'] as $nk => $dd) {
            $ddSpv = $dd['spv'] ?? 'Pak Ryan';
            if ($spv_lower !== '' && $spv_lower !== 'all' && $spv_lower !== 'semua') {
                if ((strpos($spv_lower, 'ryan') !== false || strpos($spv_lower, 'feryanto') !== false) && $ddSpv !== 'Pak Ryan') continue;
                if (strpos($spv_lower, 'alvin') !== false && $ddSpv !== 'Pak Alvin') continue;
            }
            $base = $existingByNorm[$nk] ?? [
                'id' => 9000 + $idxDec,
                'sales_account_id' => 0,
                'nama_sales' => $dd['nama'],
                'nama_spv' => $ddSpv,
                'tingkatan' => $dd['katagory'] ?: 'Executive',
                'is_active' => 1,
                'status_sales' => 'Aktif',
                'plan_spk' => '',
                'id_target_bulanan' => 0,
                'periode_label' => $periode_str,
                'target_spk_eval' => $dd['tgt_spk'],
                'realisasi_spk_eval' => $dd['akt_spk'],
                'target_do_eval' => $dd['tgt_do'],
                'realisasi_do_eval' => $dd['akt_do']
            ];
            $base['nama_sales'] = $dd['nama'];
            $base['nama_spv'] = $ddSpv;
            $base['target_spk_bulan'] = $dd['tgt_spk'];
            $base['realisasi_spk_bulan'] = $dd['akt_spk'];
            $base['target_spk'] = $dd['tgt_spk'];
            $base['realisasi_spk'] = $dd['akt_spk'];
            $base['target_do_bulan'] = $dd['tgt_do'];
            $base['realisasi_do_bulan'] = $dd['akt_do'];
            $base['target_do_eval'] = $dd['tgt_do'];
            $base['realisasi_do_eval'] = $dd['akt_do'];
            $base['target_do'] = $dd['tgt_do'];
            $base['realisasi_do'] = $dd['akt_do'];
            $decRows[] = $base;
            $idxDec++;
        }
        if (!empty($decRows)) {
            $data = $decRows;
        }
    }

    // Build SPV & Cabang DO Summary (Per Bulan, Per 4 Bulan, & Setahun) from Target Sales + Controlling Harian Dec
    $monthShortLabels = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',7=>'Jul',8=>'Ags',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'];
    $initBucket = function($label) use ($monthShortLabels) {
        $monthly = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthly[$m] = ['bulan' => $m, 'label' => $monthShortLabels[$m], 'target_do' => 0, 'actual_do' => 0, 'gap_do' => 0, 'pct_do' => 0];
        }
        return [
            'spv_name' => $label,
            'sales_count' => 0,
            'monthly' => $monthly,
            'quads' => [
                'p1' => ['label' => 'Periode 1 (Jan-Apr)', 'target_do' => 0, 'actual_do' => 0, 'gap_do' => 0, 'pct_do' => 0],
                'p2' => ['label' => 'Periode 2 (Mei-Ags)', 'target_do' => 0, 'actual_do' => 0, 'gap_do' => 0, 'pct_do' => 0],
                'p3' => ['label' => 'Periode 3 (Sep-Des)', 'target_do' => 0, 'actual_do' => 0, 'gap_do' => 0, 'pct_do' => 0]
            ],
            'annual' => ['label' => 'Setahun (2026)', 'target_do' => 0, 'actual_do' => 0, 'gap_do' => 0, 'pct_do' => 0],
            'dec_daily' => ['target_spk' => 0, 'actual_spk' => 0, 'gap_spk' => 0, 'target_do' => 0, 'actual_do' => 0, 'gap_do' => 0]
        ];
    };

    $spvTeamsSummary = [
        'Pak Ryan' => $initBucket('Pak Ryan'),
        'Pak Alvin' => $initBucket('Pak Alvin')
    ];
    $cabangSummary = $initBucket('Total Cabang');

    if ($sheetData && !empty($sheetData['roster'])) {
        foreach ($sheetData['roster'] as $sr) {
            if (!empty($sr['is_resigned'])) continue;
            $tSpv = ($sr['spv'] === 'Pak Alvin') ? 'Pak Alvin' : 'Pak Ryan';
            $spvTeamsSummary[$tSpv]['sales_count']++;
            $cabangSummary['sales_count']++;

            $sMonths = $sr['months'] ?? [];
            for ($m = 1; $m <= 12; $m++) {
                $mt = isset($sMonths[$m]['target']) && $sMonths[$m]['target'] !== null ? intval($sMonths[$m]['target']) : 0;
                $ma = intval($sMonths[$m]['actual'] ?? 0);
                $spvTeamsSummary[$tSpv]['monthly'][$m]['target_do'] += $mt;
                $spvTeamsSummary[$tSpv]['monthly'][$m]['actual_do'] += $ma;
                $cabangSummary['monthly'][$m]['target_do'] += $mt;
                $cabangSummary['monthly'][$m]['actual_do'] += $ma;
            }

            $yrT = intval($sr['target_do_year'] ?? 0);
            $yrA = intval($sr['real_do_year'] ?? 0);
            $spvTeamsSummary[$tSpv]['annual']['target_do'] += $yrT;
            $spvTeamsSummary[$tSpv]['annual']['actual_do'] += $yrA;
            $cabangSummary['annual']['target_do'] += $yrT;
            $cabangSummary['annual']['actual_do'] += $yrA;

            $nk = $sr['norm'] ?? '';
            if ($nk === 'shovia') $nk = 'shoviasyafany';
            if ($decDailyData && isset($decDailyData['by_norm'][$nk])) {
                $dd = $decDailyData['by_norm'][$nk];
                $spvTeamsSummary[$tSpv]['dec_daily']['target_spk'] += intval($dd['tgt_spk']);
                $spvTeamsSummary[$tSpv]['dec_daily']['actual_spk'] += intval($dd['akt_spk']);
                $spvTeamsSummary[$tSpv]['dec_daily']['target_do'] += intval($dd['tgt_do']);
                $spvTeamsSummary[$tSpv]['dec_daily']['actual_do'] += intval($dd['akt_do']);
                $cabangSummary['dec_daily']['target_spk'] += intval($dd['tgt_spk']);
                $cabangSummary['dec_daily']['actual_spk'] += intval($dd['akt_spk']);
                $cabangSummary['dec_daily']['target_do'] += intval($dd['tgt_do']);
                $cabangSummary['dec_daily']['actual_do'] += intval($dd['akt_do']);
            }
        }
    }

    $finalizeBucket = function(&$b) {
        for ($m = 1; $m <= 12; $m++) {
            $t = $b['monthly'][$m]['target_do'];
            $a = $b['monthly'][$m]['actual_do'];
            $b['monthly'][$m]['gap_do'] = $a - $t;
            $b['monthly'][$m]['pct_do'] = $t > 0 ? round(($a / $t) * 100) : 0;
            $qKey = ($m <= 4) ? 'p1' : (($m <= 8) ? 'p2' : 'p3');
            $b['quads'][$qKey]['target_do'] += $t;
            $b['quads'][$qKey]['actual_do'] += $a;
        }
        foreach (['p1', 'p2', 'p3'] as $qk) {
            $qt = $b['quads'][$qk]['target_do'];
            $qa = $b['quads'][$qk]['actual_do'];
            $b['quads'][$qk]['gap_do'] = $qa - $qt;
            $b['quads'][$qk]['pct_do'] = $qt > 0 ? round(($qa / $qt) * 100) : 0;
        }
        $at = $b['annual']['target_do'];
        $aa = $b['annual']['actual_do'];
        $b['annual']['gap_do'] = $aa - $at;
        $b['annual']['pct_do'] = $at > 0 ? round(($aa / $at) * 100) : 0;
        $b['dec_daily']['gap_spk'] = $b['dec_daily']['actual_spk'] - $b['dec_daily']['target_spk'];
        $b['dec_daily']['gap_do'] = $b['dec_daily']['actual_do'] - $b['dec_daily']['target_do'];
        $b['monthly'] = array_values($b['monthly']);
    };

    // Override SPV monthly, 4-month (quad), and annual DO targets/actuals from Dashboard Cabang source:
    // Google Sheet "Target SPV 2026" (gid=191887309)
    $fetchTargetSpvSheet2026 = function() {
        $cacheFile = sys_get_temp_dir() . '/sft_target_spv_2026.csv';
        $csvText = '';
        if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 300) {
            $csvText = @file_get_contents($cacheFile);
        }
        if (!$csvText || strlen($csvText) < 100) {
            $url = 'https://docs.google.com/spreadsheets/d/1fvam5FfR1AIKKmv68RGf0dKy2lNpUv-dWc7sbqAe4k4/export?format=csv&gid=191887309';
            if (function_exists('curl_init')) {
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_TIMEOUT => 12,
                    CURLOPT_SSL_VERIFYPEER => false
                ]);
                $resp = curl_exec($ch);
                $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                if ($code === 200 && $resp && stripos($resp, '<!doctype') === false) {
                    $csvText = $resp;
                    @file_put_contents($cacheFile, $csvText);
                }
            }
            if (!$csvText) {
                $ctx = stream_context_create(['http' => ['timeout' => 12]]);
                $resp = @file_get_contents($url, false, $ctx);
                if ($resp && stripos($resp, '<!doctype') === false) {
                    $csvText = $resp;
                    @file_put_contents($cacheFile, $csvText);
                }
            }
        }
        if (!$csvText) return null;

        $lines = preg_split("/\r\n|\n|\r/", $csvText);
        $parsed = [];
        foreach ($lines as $line) {
            if (trim($line) === '') continue;
            $r = str_getcsv($line);
            $labelCol = strtoupper(trim($r[1] ?? ''));
            if (strpos($labelCol, 'TOTAL SPV') !== 0) continue;
            $rawSpv = strtolower(trim($r[0] ?? ''));
            $spvName = '';
            if (strpos($rawSpv, 'ryan') !== false || strpos($rawSpv, 'feryanto') !== false) $spvName = 'Pak Ryan';
            elseif (strpos($rawSpv, 'alvin') !== false) $spvName = 'Pak Alvin';
            elseif (strpos($rawSpv, 'riva') !== false) $spvName = 'Pak Riva';
            if (!$spvName || isset($parsed[$spvName])) continue;

            $months = [];
            $sumT = 0;
            $sumA = 0;
            for ($m = 1; $m <= 12; $m++) {
                $base = 2 + ($m - 1) * 4;
                $tgt = intval(preg_replace('/[^\d-]/', '', $r[$base] ?? '0'));
                $act = intval(preg_replace('/[^\d-]/', '', $r[$base + 1] ?? '0'));
                $months[$m] = ['target' => $tgt, 'actual' => $act];
                $sumT += $tgt;
                $sumA += $act;
            }
            $annT = isset($r[56]) && trim($r[56]) !== '' ? intval(preg_replace('/[^\d-]/', '', $r[56])) : $sumT;
            $annA = isset($r[57]) && trim($r[57]) !== '' ? intval(preg_replace('/[^\d-]/', '', $r[57])) : $sumA;
            $parsed[$spvName] = [
                'months' => $months,
                'annual_target' => $annT,
                'annual_actual' => $annA
            ];
        }
        return !empty($parsed) ? $parsed : null;
    };

    $spvSheet2026 = $fetchTargetSpvSheet2026();
    if ($spvSheet2026) {
        // Reset cabang monthly/annual DO totals to sum cleanly from Target SPV 2026
        for ($m = 1; $m <= 12; $m++) {
            $cabangSummary['monthly'][$m]['target_do'] = 0;
            $cabangSummary['monthly'][$m]['actual_do'] = 0;
        }
        $cabangSummary['annual']['target_do'] = 0;
        $cabangSummary['annual']['actual_do'] = 0;

        foreach ($spvSheet2026 as $spvName => $sData) {
            if (!isset($spvTeamsSummary[$spvName])) {
                $spvTeamsSummary[$spvName] = $initBucket($spvName);
            }
            for ($m = 1; $m <= 12; $m++) {
                $mt = $sData['months'][$m]['target'];
                $ma = $sData['months'][$m]['actual'];
                $spvTeamsSummary[$spvName]['monthly'][$m]['target_do'] = $mt;
                $spvTeamsSummary[$spvName]['monthly'][$m]['actual_do'] = $ma;
                $cabangSummary['monthly'][$m]['target_do'] += $mt;
                $cabangSummary['monthly'][$m]['actual_do'] += $ma;
            }
            $spvTeamsSummary[$spvName]['annual']['target_do'] = $sData['annual_target'];
            $spvTeamsSummary[$spvName]['annual']['actual_do'] = $sData['annual_actual'];
            $cabangSummary['annual']['target_do'] += $sData['annual_target'];
            $cabangSummary['annual']['actual_do'] += $sData['annual_actual'];
        }
    }

    foreach ($spvTeamsSummary as $k => &$tb) {
        $finalizeBucket($tb);
    }
    unset($tb);
    $finalizeBucket($cabangSummary);

    echo json_encode([
        "status" => "success",
        "periode" => $periode_str,
        "evaluasi_do_label" => "Per Evaluasi (4 Bulan)",
        "spv_summary" => [
            "teams" => $spvTeamsSummary,
            "total_cabang" => $cabangSummary
        ],
        "data" => $data
    ]);
    if ($conn) { $conn->close(); }
    exit();
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $action = isset($data['action']) ? $data['action'] : '';

    if ($action === 'save_target_single') {
        $sales_account_id = intval($data['sales_account_id'] ?? 0);
        $periode_bulan = intval($data['periode_bulan'] ?? date('n'));
        $target_spk = intval($data['target_spk'] ?? 0);
        $target_do = intval($data['target_do'] ?? 0);
        $realisasi_spk = intval($data['realisasi_spk'] ?? 0);
        $realisasi_do = intval($data['realisasi_do'] ?? 0);
        $plan_spk = $conn->real_escape_string(trim($data['plan_spk'] ?? ''));

        if ($sales_account_id === 0) {
            echo json_encode(["status" => "error", "message" => "ID sales tidak valid!"]);
            $conn->close();
            exit();
        }

        $check = $conn->query("SELECT id_target_bulanan FROM target_do_bulanan WHERE sales_account_id = $sales_account_id AND periode_bulan = $periode_bulan");
        if ($check && $check->num_rows > 0) {
            $row = $check->fetch_assoc();
            $id = $row['id_target_bulanan'];
            $sql = "UPDATE target_do_bulanan SET target_spk = $target_spk, target_do = $target_do, realisasi_spk = $realisasi_spk, realisasi_do = $realisasi_do, plan_spk = '$plan_spk', is_manual_spk = 1, is_manual_do = 1, is_manual_target_spk = 1, is_manual_target_do = 1 WHERE id_target_bulanan = $id";
        } else {
            $periode_tahun = date('Y');
            $sql = "INSERT INTO target_do_bulanan (sales_account_id, periode_bulan, periode_tahun, target_spk, target_do, realisasi_spk, realisasi_do, plan_spk, is_manual_spk, is_manual_do, is_manual_target_spk, is_manual_target_do) 
                    VALUES ($sales_account_id, $periode_bulan, $periode_tahun, $target_spk, $target_do, $realisasi_spk, $realisasi_do, '$plan_spk', 1, 1, 1, 1)";
        }

        if ($conn->query($sql)) {
            // Push ke Google Spreadsheet secara otomatis (Two-Way Sync)
            if (file_exists(__DIR__ . '/api_sheets_sync.php')) {
                require_once __DIR__ . '/api_sheets_sync.php';
                if (function_exists('pushTargetToGoogleSheets')) {
                    pushTargetToGoogleSheets($conn, $sales_account_id, $target_spk, $target_do, $realisasi_spk, $realisasi_do);
                }
            }
            echo json_encode(["status" => "success", "message" => "Target & Actual bulanan berhasil disimpan & disinkronkan ke Google Spreadsheet!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menyimpan: " . $conn->error]);
        }
        $conn->close();
        exit();
    }

    if ($action === 'update_tingkatan') {
        $sales_account_id = intval($data['sales_account_id'] ?? 0);
        $tingkatan = $conn->real_escape_string(trim($data['tingkatan'] ?? 'Executive'));

        if ($sales_account_id > 0) {
            $conn->query("UPDATE sales_accounts SET tingkatan = '$tingkatan' WHERE id = $sales_account_id");
            
            $tgt_spk = 7; $tgt_do = 5;
            if (stripos($tingkatan, 'magang') !== false) { $tgt_spk = 3; $tgt_do = 2; }
            elseif (stripos($tingkatan, 'junior') !== false) { $tgt_spk = 5; $tgt_do = 3; }
            elseif (stripos($tingkatan, 'executive') !== false) { $tgt_spk = 7; $tgt_do = 5; }
            elseif (stripos($tingkatan, 'senior') !== false) { $tgt_spk = 8; $tgt_do = 7; }

            $cur_m = intval(date('n'));
            $conn->query("UPDATE target_do_bulanan SET target_spk = $tgt_spk, target_do = $tgt_do WHERE sales_account_id = $sales_account_id AND periode_bulan = $cur_m AND (is_manual_target_spk = 0 OR is_manual_target_spk IS NULL)");

            // Push ke Google Spreadsheet
            if (file_exists(__DIR__ . '/api_sheets_sync.php')) {
                require_once __DIR__ . '/api_sheets_sync.php';
                if (function_exists('pushTargetToGoogleSheets')) {
                    $q_chk = $conn->query("SELECT realisasi_spk, realisasi_do FROM target_do_bulanan WHERE sales_account_id = $sales_account_id AND periode_bulan = $cur_m LIMIT 1");
                    $r_spk = 0; $r_do = 0;
                    if ($q_chk && $c_r = $q_chk->fetch_assoc()) {
                        $r_spk = intval($c_r['realisasi_spk']);
                        $r_do = intval($c_r['realisasi_do']);
                    }
                    pushTargetToGoogleSheets($conn, $sales_account_id, $tgt_spk, $tgt_do, $r_spk, $r_do);
                }
            }

            echo json_encode(["status" => "success", "message" => "Tingkatan wiraniaga dan target berhasil diperbarui & disinkronkan ke Google Spreadsheet!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "ID sales tidak valid!"]);
        }
        $conn->close();
        exit();
    }

    echo json_encode(["status" => "error", "message" => "Aksi tidak dikenali!"]);
    $conn->close();
    exit();
}
