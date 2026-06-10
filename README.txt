RME Bencana RSND - versi XAMPP

Struktur folder:
- index.php          : form utama Rekam Medis Bencana elektronik
- save.php           : penyimpanan data ke data/records.json
- records.php        : daftar data yang sudah disimpan
- style.css          : tampilan visual
- script.js          : interaksi form, status lokalis, autosave, preview
- assets/body-localis.jpg : gambar anatomi untuk status lokalis
- data/records.json  : file hasil simpan, dibuat otomatis saat form pertama disimpan

Cara menjalankan di XAMPP:
1. Ekstrak folder rme-bencana-rsnd ke htdocs, contoh:
   C:\xampp\htdocs\rme-bencana-rsnd
2. Jalankan Apache dari XAMPP Control Panel.
3. Buka browser:
   http://localhost/rme-bencana-rsnd/
4. Isi form lalu klik Simpan RME.
5. Data tersimpan di:
   C:\xampp\htdocs\rme-bencana-rsnd\data\records.json
6. Daftar data dapat dibuka melalui:
   http://localhost/rme-bencana-rsnd/records.php

Catatan:
- Versi ini memakai PHP file-based storage, belum memakai database MySQL.
- Untuk lingkungan rumah sakit sungguhan, perlu ditambahkan autentikasi pengguna, hak akses, enkripsi, backup, audit trail, dan validasi standar keamanan data kesehatan.
