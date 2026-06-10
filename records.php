<?php
$file = __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'records.json';
$records = [];
if (file_exists($file)) {
    $decoded = json_decode(file_get_contents($file), true);
    if (is_array($decoded)) {
        $records = $decoded;
    }
}
$records = array_reverse($records);
function esc($value) {
    if (is_array($value)) {
        return htmlspecialchars(implode(', ', $value), ENT_QUOTES, 'UTF-8');
    }
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data RME Bencana</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="records-page">
    <div class="records-head no-print">
      <h1>Data Rekam Medis Bencana</h1>
      <div>
        <a class="secondary link-btn" href="index.php">Input baru</a>
        <button class="secondary" onclick="window.print()">Cetak daftar</button>
      </div>
    </div>

    <?php if (!$records): ?>
      <div class="alert">Belum ada data tersimpan. Data akan masuk ke folder <strong>data/records.json</strong> setelah form disimpan.</div>
    <?php else: ?>
      <div class="table-wrap">
        <table class="records-table">
          <thead>
            <tr>
              <th>Waktu Simpan</th>
              <th>No. Pasien</th>
              <th>Nama/Inisial</th>
              <th>Triase</th>
              <th>Lokasi Bencana</th>
              <th>Diagnosa</th>
              <th>Tindak Lanjut</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($records as $r): ?>
              <tr>
                <td><?php echo esc($r['saved_at'] ?? ''); ?></td>
                <td><?php echo esc($r['id'] ?? $r['no_pasien_bencana'] ?? ''); ?></td>
                <td><?php echo esc($r['nama_pasien'] ?? ''); ?></td>
                <td><?php echo esc($r['triage'] ?? ''); ?></td>
                <td><?php echo esc($r['lokasi_bencana'] ?? ''); ?></td>
                <td><?php echo esc($r['diagnosa'] ?? ''); ?></td>
                <td><?php echo esc($r['tindak_lanjut'] ?? ''); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
