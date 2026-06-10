<?php
function clean_value($value) {
    if (is_array($value)) {
        return array_map('clean_value', $value);
    }
    return trim((string)$value);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$dataDir = __DIR__ . DIRECTORY_SEPARATOR . 'data';
if (!is_dir($dataDir)) {
    mkdir($dataDir, 0775, true);
}

$file = $dataDir . DIRECTORY_SEPARATOR . 'records.json';
$records = [];
if (file_exists($file)) {
    $json = file_get_contents($file);
    $decoded = json_decode($json, true);
    if (is_array($decoded)) {
        $records = $decoded;
    }
}

$record = clean_value($_POST);
$record['id'] = $record['no_pasien_bencana'] ?: ('BNC-' . date('Ymd-His'));
$record['saved_at'] = date('c');
$record['client_ip'] = $_SERVER['REMOTE_ADDR'] ?? 'local';

$records[] = $record;
file_put_contents($file, json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

header('Location: index.php?saved=1');
exit;
