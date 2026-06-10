<?php
$today = date('Y-m-d');
$time = date('H:i');
$saved = isset($_GET['saved']) ? $_GET['saved'] : '';
$nomorOtomatis = 'BNC-' . date('Ymd-His');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rekam Medis Bencana RSND</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="app-shell">
    <aside class="side-panel no-print">
      <div class="brand-mini">
        <div class="mark">+</div>
        <div>
          <strong>RME Bencana</strong>
          <span>RSND</span>
        </div>
      </div>
      <button type="button" class="nav-btn active" data-target="identitas">Identitas</button>
      <button type="button" class="nav-btn" data-target="bencana">Bencana</button>
      <button type="button" class="nav-btn" data-target="triase">Triase</button>
      <button type="button" class="nav-btn" data-target="pemeriksaan">Pemeriksaan</button>
      <button type="button" class="nav-btn" data-target="diagnosa">Diagnosa & Rencana</button>
      <button type="button" class="nav-btn" data-target="lanjut">Tindak Lanjut</button>
      <div class="side-note">
        <span>Status draf tersimpan otomatis di browser.</span>
        <button type="button" id="clearDraftBtn">Hapus draf</button>
      </div>
    </aside>

    <main class="main-panel">
      <?php if ($saved === '1'): ?>
        <div class="alert success no-print">Data berhasil disimpan ke <strong>data/records.json</strong>.</div>
      <?php endif; ?>

      <form id="rmeForm" method="post" action="save.php" autocomplete="off">
        <input type="hidden" name="created_date" value="<?php echo htmlspecialchars($today); ?>">
        <input type="hidden" name="bodymap_data" id="bodymapData">

        <section class="sheet" id="identitas">
          <div class="rm-code">RM B/01</div>
          <header class="form-header">
            <div class="hospital-block">
              <div class="hospital-logo"><span class="logo-plus">+</span><span class="logo-text">RSND</span></div>
              <div class="hospital-address">Jl. Prof Soedarto, SH., Tembalang, Semarang<br>e-mail: rsnd@fk.undip.ac.id</div>
              <h1>Rekam Medis Bencana</h1>
              <p>Disaster Medical Record</p>
            </div>
            <div class="identity-grid top-identity">
              <label>No. Pasien Bencana<input name="no_pasien_bencana" value="<?php echo htmlspecialchars($nomorOtomatis); ?>"></label>
              <label>No. Rekam Medis<input name="no_rekam_medis" placeholder="00 / 00 / 00"></label>
              <label>NIK<input name="nik" inputmode="numeric"></label>
              <div class="row-2">
                <label>Nama/Inisial Pasien<input name="nama_pasien"></label>
                <label>Jenis Kelamin<select name="jenis_kelamin"><option value="">P/L</option><option>Pria</option><option>Wanita</option><option>Tidak diketahui</option></select></label>
              </div>
              <div class="row-2">
                <label>Tanggal Lahir<input type="date" name="tanggal_lahir"></label>
                <label>Umur<input type="number" min="0" name="umur" placeholder="tahun"></label>
              </div>
              <label>Alamat sesuai KTP<textarea name="alamat" rows="2"></textarea></label>
              <label>No. Telepon/HP<input name="telepon"></label>
            </div>
          </header>

          <div class="instruction-box no-print">
            <strong>Petunjuk ringkas:</strong> isi data identitas, pilih kategori dengan checkbox/radio, tandai status lokalis pada gambar, lalu simpan atau cetak.
          </div>
        </section>

        <section class="sheet" id="bencana">
          <h2>Jenis Bencana dan Data Kejadian</h2>
          <div class="grid two">
            <div class="card">
              <h3>Penemu/Pengantar</h3>
              <label>Nama Penemu/Pengantar<input name="penemu_pengantar"></label>
              <label>No. Telepon/HP<input name="telepon_pengantar"></label>
              <fieldset class="inline-options">
                <legend>Cara Datang</legend>
                <label><input type="radio" name="cara_datang" value="Ambulance"> Ambulance</label>
                <label><input type="radio" name="cara_datang" value="Evakuasi"> Evakuasi</label>
                <label><input type="radio" name="cara_datang" value="Lainnya"> Lainnya</label>
                <input name="cara_datang_lain" placeholder="keterangan lainnya">
              </fieldset>
            </div>
            <div class="card">
              <h3>Lokasi dan Waktu</h3>
              <label>Lokasi Ditemukan<input name="lokasi_ditemukan"></label>
              <label>Lokasi Bencana<input name="lokasi_bencana"></label>
              <div class="row-2">
                <label>Tanggal Kejadian<input type="date" name="tanggal_kejadian" value="<?php echo htmlspecialchars($today); ?>"></label>
                <label>Jam Kejadian<input type="time" name="jam_kejadian" value="<?php echo htmlspecialchars($time); ?>"></label>
              </div>
            </div>
          </div>

          <div class="disaster-board">
            <fieldset class="card option-card">
              <legend>Bencana Alam</legend>
              <label><input type="checkbox" name="bencana_alam[]" value="Banjir"> Banjir</label>
              <label><input type="checkbox" name="bencana_alam[]" value="Tanah Longsor"> Tanah Longsor</label>
              <label><input type="checkbox" name="bencana_alam[]" value="Gunung Meletus"> Gunung Meletus</label>
              <label><input type="checkbox" name="bencana_alam[]" value="Lainnya"> Lainnya</label>
              <input name="bencana_alam_lain" placeholder="sebutkan">
            </fieldset>
            <fieldset class="card option-card">
              <legend>Bencana Non Alam</legend>
              <label><input type="checkbox" name="bencana_non_alam[]" value="Kebakaran"> Kebakaran</label>
              <label><input type="checkbox" name="bencana_non_alam[]" value="Wabah/KLB"> Wabah/KLB</label>
              <label><input type="checkbox" name="bencana_non_alam[]" value="Kecelakaan Industri"> Kecelakaan Industri</label>
              <label><input type="checkbox" name="bencana_non_alam[]" value="Lainnya"> Lainnya</label>
              <input name="bencana_non_alam_lain" placeholder="sebutkan">
            </fieldset>
            <fieldset class="card option-card">
              <legend>Bencana Sosial</legend>
              <label><input type="checkbox" name="bencana_sosial[]" value="Aksi Buruh"> Aksi Buruh</label>
              <label><input type="checkbox" name="bencana_sosial[]" value="Tawuran"> Tawuran</label>
              <label><input type="checkbox" name="bencana_sosial[]" value="Terorisme"> Terorisme</label>
              <label><input type="checkbox" name="bencana_sosial[]" value="Lainnya"> Lainnya</label>
              <input name="bencana_sosial_lain" placeholder="sebutkan">
            </fieldset>
          </div>
        </section>

        <section class="sheet" id="triase">
          <h2>Jenis Kejadian, Triase, dan Masalah Utama</h2>
          <div class="triage-grid">
            <label class="triage-card p1"><input type="radio" name="triage" value="P1 Merah"><span>P1</span><strong>Merah</strong><em>Segera</em></label>
            <label class="triage-card p2"><input type="radio" name="triage" value="P2 Kuning"><span>P2</span><strong>Kuning</strong><em>Mendesak</em></label>
            <label class="triage-card p3"><input type="radio" name="triage" value="P3 Hijau"><span>P3</span><strong>Hijau</strong><em>Bisa ditunda</em></label>
            <label class="triage-card p0"><input type="radio" name="triage" value="P0 Hitam"><span>P0</span><strong>Hitam</strong><em>Meninggal</em></label>
          </div>

          <div class="grid two">
            <fieldset class="card option-card">
              <legend>Jenis Kegawatan</legend>
              <label><input type="checkbox" name="jenis_kegawatan[]" value="Jalan Nafas"> Jalan Nafas</label>
              <label><input type="checkbox" name="jenis_kegawatan[]" value="Pernafasan"> Pernafasan</label>
              <label><input type="checkbox" name="jenis_kegawatan[]" value="Sirkulasi"> Sirkulasi</label>
              <label><input type="checkbox" name="jenis_kegawatan[]" value="Neurologi"> Neurologi</label>
            </fieldset>
            <fieldset class="card option-card multi-col">
              <legend>Masalah Utama</legend>
              <label><input type="checkbox" name="masalah_utama[]" value="Tr. Kapitasi"> Tr. Kapitasi</label>
              <label><input type="checkbox" name="masalah_utama[]" value="Tr. Pelvix"> Tr. Pelvix</label>
              <label><input type="checkbox" name="masalah_utama[]" value="Tr. Spinal"> Tr. Spinal</label>
              <label><input type="checkbox" name="masalah_utama[]" value="Luka Bakar"> Luka Bakar</label>
              <label><input type="checkbox" name="masalah_utama[]" value="Tr. Thorax"> Tr. Thorax</label>
              <label><input type="checkbox" name="masalah_utama[]" value="Kekacauan"> Kekacauan</label>
              <label><input type="checkbox" name="masalah_utama[]" value="Tr. Kimiawi"> Tr. Kimiawi</label>
              <label><input type="checkbox" name="masalah_utama[]" value="Lain-Lain"> Lain-Lain</label>
              <label><input type="checkbox" name="masalah_utama[]" value="Tr. Cemas/Sedih/Depresi"> Tr. Cemas/Sedih/Depresi</label>
            </fieldset>
          </div>

          <div class="grid three">
            <label>Riwayat Alergi<textarea name="riwayat_alergi" rows="3"></textarea></label>
            <label>Riwayat Penyakit<textarea name="riwayat_penyakit" rows="3"></textarea></label>
            <label>Anamnesis<textarea name="anamnesis" rows="3"></textarea></label>
          </div>
        </section>

        <section class="sheet" id="pemeriksaan">
          <h2>Pemeriksaan Fisik dan Status Lokalis</h2>
          <div class="grid two uneven">
            <div class="card">
              <h3>Pemeriksaan Fisik</h3>
              <div class="gcs-row">
                <label>GCS E<input type="number" min="1" max="4" name="gcs_e"></label>
                <label>M<input type="number" min="1" max="6" name="gcs_m"></label>
                <label>V<input type="number" min="1" max="5" name="gcs_v"></label>
                <label>Total<input readonly id="gcsTotal" name="gcs_total" placeholder="otomatis"></label>
              </div>
              <h3>Tanda Vital</h3>
              <div class="vital-grid">
                <label>Nadi /mnt<input type="number" name="nadi"></label>
                <label>Respirasi /mnt<input type="number" name="respirasi"></label>
                <label>Suhu °C<input type="number" step="0.1" name="suhu"></label>
                <label>SpO2 %<input type="number" name="spo2"></label>
                <label>Tekanan Darah<input name="tekanan_darah" placeholder="120/80"></label>
              </div>

              <fieldset class="inline-options">
                <legend>Nyeri</legend>
                <label><input type="radio" name="nyeri" value="Ya"> Ya</label>
                <label><input type="radio" name="nyeri" value="Tidak"> Tidak</label>
              </fieldset>
              <div class="pain-scale" aria-label="Skala nyeri 0 sampai 10">
                <?php for ($i = 0; $i <= 10; $i++): ?>
                  <label><input type="radio" name="skala_nyeri" value="<?php echo $i; ?>"><span><?php echo $i; ?></span></label>
                <?php endfor; ?>
              </div>
              <p class="scale-note">0 tidak nyeri, 1-3 ringan, 4-6 sedang, 7-10 berat.</p>
              <label>Pemeriksaan Psikiatri<textarea name="pemeriksaan_psikiatri" rows="5"></textarea></label>
            </div>

            <div class="card body-card">
              <div class="body-card-head">
                <h3>Status Lokalis</h3>
                <div class="no-print">
                  <button type="button" class="small-btn" id="undoMarkBtn">Undo</button>
                  <button type="button" class="small-btn" id="clearMapBtn">Bersihkan</button>
                </div>
              </div>
              <div class="canvas-wrap">
                <img id="bodyMapImage" src="assets/body-localis.jpg" alt="Peta tubuh status lokalis">
                <canvas id="bodyCanvas"></canvas>
              </div>
              <label>Catatan Status Lokalis<textarea name="catatan_lokalis" rows="3" placeholder="contoh: luka robek regio frontal, nyeri tekan thorax kanan"></textarea></label>
            </div>
          </div>
        </section>

        <section class="sheet" id="diagnosa">
          <h2>Diagnosa, Terapi, dan Rencana Tindakan</h2>
          <div class="grid two">
            <div class="card">
              <label>Diagnosa<textarea name="diagnosa" rows="4"></textarea></label>
              <label>ICD 10<input name="icd_10"></label>
              <label>Terapi/Tindakan<textarea name="terapi_tindakan" rows="4"></textarea></label>
              <label>ICD 9 CM<input name="icd_9_cm"></label>
              <label>Obat<textarea name="obat" rows="4"></textarea></label>
            </div>
            <div class="card">
              <h3>Rencana Tindakan</h3>
              <div class="plan-table">
                <label><span><input type="checkbox" name="rencana_tindakan[]" value="Radiologi"> Radiologi</span><input type="time" name="jam_radiologi"></label>
                <label><span><input type="checkbox" name="rencana_tindakan[]" value="Laboratorium"> Laboratorium</span><input type="time" name="jam_laboratorium"></label>
                <label><span><input type="checkbox" name="rencana_tindakan[]" value="EKG"> EKG</span><input type="time" name="jam_ekg"></label>
                <label><span><input type="checkbox" name="rencana_tindakan[]" value="Operasi"> Operasi</span><input type="time" name="jam_operasi"></label>
                <label><span><input type="checkbox" name="rencana_tindakan[]" value="Konsultasi"> Konsultasi</span><input type="time" name="jam_konsultasi"></label>
                <label><span><input type="checkbox" name="rencana_tindakan[]" value="Lainnya"> Lainnya</span><input type="time" name="jam_lainnya"></label>
              </div>
              <label>Keterangan rencana lain<textarea name="rencana_lain" rows="4"></textarea></label>
            </div>
          </div>
        </section>

        <section class="sheet" id="lanjut">
          <h2>Tindak Lanjut dan Autentifikasi Petugas</h2>
          <div class="grid two">
            <fieldset class="card option-card multi-col">
              <legend>Tindak Lanjut</legend>
              <label><input type="checkbox" name="tindak_lanjut[]" value="Diizinkan Pulang"> Diizinkan Pulang</label>
              <label><input type="checkbox" name="tindak_lanjut[]" value="Dirawat di RS lapangan"> Dirawat di RS lapangan</label>
              <label><input type="checkbox" name="tindak_lanjut[]" value="APS"> APS</label>
              <label><input type="checkbox" name="tindak_lanjut[]" value="Meninggal"> Meninggal</label>
              <label><input type="checkbox" name="tindak_lanjut[]" value="Melarikan diri"> Melarikan diri</label>
              <label><input type="checkbox" name="tindak_lanjut[]" value="Dirujuk ke RS"> Dirujuk ke RS</label>
              <label><input type="checkbox" name="tindak_lanjut[]" value="Lainnya"> Lainnya</label>
              <input name="tindak_lanjut_lain" placeholder="keterangan lainnya">
              <label>Tanggal tindak lanjut<input type="date" name="tanggal_tindak_lanjut"></label>
              <label>Jam<input type="time" name="jam_tindak_lanjut"></label>
              <label>RS Rujukan<input name="rs_rujukan"></label>
              <label>Tanggal/Jam Meninggal<input name="waktu_meninggal" placeholder="tanggal dan jam"></label>
            </fieldset>
            <div class="card">
              <h3>Transportasi dan Pengantar</h3>
              <fieldset class="inline-options">
                <legend>Transportasi</legend>
                <label><input type="radio" name="transportasi" value="Ambulance"> Ambulance</label>
                <label><input type="radio" name="transportasi" value="Mobil"> Mobil</label>
                <label><input type="radio" name="transportasi" value="Lainnya"> Lainnya</label>
              </fieldset>
              <label>Keterangan transportasi<input name="transportasi_lain"></label>
              <label>Pengantar<input name="pengantar_lanjut"></label>
              <label>No. Telp/HP Pengantar<input name="telepon_pengantar_lanjut"></label>
            </div>
          </div>

          <div class="signature-board">
            <label>Semarang, <input type="date" name="tanggal_autentikasi" value="<?php echo htmlspecialchars($today); ?>"></label>
            <div class="signature-grid">
              <label>Dokter<input name="dokter" placeholder="nama dokter"></label>
              <label>Perawat<input name="perawat" placeholder="nama perawat"></label>
              <label>Petugas Rekam Medis<input name="petugas_rekam_medis" placeholder="nama petugas"></label>
            </div>
          </div>
        </section>

        <div class="action-bar no-print">
          <button type="button" id="previewBtn" class="secondary">Preview ringkas</button>
          <button type="button" onclick="window.print()" class="secondary">Cetak</button>
          <a href="records.php" class="secondary link-btn">Lihat data tersimpan</a>
          <button type="submit" class="primary">Simpan RME</button>
        </div>
      </form>
    </main>
  </div>

  <dialog id="previewDialog">
    <div class="dialog-head">
      <h2>Preview Ringkas</h2>
      <button type="button" id="closePreview">Tutup</button>
    </div>
    <div id="previewContent"></div>
  </dialog>

  <script src="script.js"></script>
</body>
</html>
