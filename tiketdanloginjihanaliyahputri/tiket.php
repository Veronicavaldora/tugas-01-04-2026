<?php
// Session dan autentikasi
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php?logout=1');
    exit;
}

/*
    PENJELASAN RINCI (untuk presentasi ke guru)

    Struktur file ini (singkat):
    - Bagian PHP di bagian atas: menyimpan data harga, menerima data form (POST),
        melakukan pemrosesan sederhana (mencari harga berdasarkan kode+kls dan menghitung total).
    - Bagian HTML: menampilkan form yang user isi (nama, maskapai, kelas, jumlah).
    - Bagian JavaScript: membuat ringkasan langsung (live preview) supaya user melihat harga/total
        sebelum mengirim form ke server. JS ini bersifat tambahan — logika pembayaran
        utama tetap dijalankan oleh PHP setelah form dikirim.

    Penjelasan teknis untuk masing-masing bagian (bahasa mudah tapi detail):

    1) Variabel $harga
         - Tipe: array asosiatif multi-dimensi.
         - Struktur: $harga['KODE']['nama'] = nama maskapai;
                                 $harga['KODE']['Eksekutif'] = harga integer;
         - Contoh: $harga['GRD']['Eksekutif'] = 1500000;

    2) Inisialisasi variabel
         - Kita siapkan variabel kosong/0 (mis. $nama='', $jumlah=0) supaya saat file dimuat
             sebelum ada input, PHP tidak mengeluarkan peringatan (notice) tentang variabel yang belum di-set.

    3) Pemrosesan form (server-side)
         - Kondisi: if (isset($_POST['simpan'])) => berarti user menekan tombol submit bernama 'simpan'.
         - Ambil data dari user menggunakan $_POST; gunakan operator null-coalescing (??) untuk default.
         - Penting: cast jumlah ke integer dengan (int) untuk memastikan tipe angka saat menghitung.
         - Cari data harga dengan mengecek apakah $harga[$kode] ada. Jika ada, ambil nama maskapai,
             ambil harga sesuai kelas (jika kelas tidak ada, gunakan 0 sebagai fallback), lalu kalikan jumlah.

    4) Keamanan dasar dan catatan
         - Saat menampilkan input kembali di HTML, gunakan htmlspecialchars() untuk mencegah XSS
             (cross-site scripting) dari input user.
         - Kode ini belum lengkap untuk produksi: tidak ada validasi server-side yang ketat,
             tidak ada pengecekan CSRF, dan tidak ada sanitasi lebih lanjut untuk input yang sensitif.
         - Untuk tugas sekolah, ini cukup sebagai demo alur: input -> proses di server -> output.

    5) JavaScript (ringkasan)
         - Kita meng-encode array $harga ke JSON lalu dipakai di JS untuk menghitung harga/total
             saat user memilih opsi (real-time preview).
         - JS hanya membaca nilai form (DOM), mencari harga dari objek HARGA, lalu menampilkan
             harga per tiket dan total. Ini membuat UX lebih cepat tapi bukan pengganti proses server.

    6) Cara menjelaskan ke guru langkah-langkah saat demo
         - Tunjukkan array $harga sebagai data sumber.
         - Isi form (pilih maskapai, kelas, jumlah) dan tunjukkan ringkasan berubah (JS).
         - Tekan tombol "Pesan" -> jelaskan PHP menerima data via POST, mencari harga, dan menghitung total.
         - Tunjukkan bahwa nilai tetap aman tampil karena kita pakai htmlspecialchars saat echo.

    Catatan: komentar di bawah baris-baris kode juga menjelaskan tiap langkah lebih detail.
*/

// data harga tiket
$harga = [
    'GRD' => [
        'nama' => 'Garuda',
        'Eksekutif' => 1500000,
        'Bisnis'    => 900000,
        'Ekonomi'   => 500000
    ],
    'MPT' => [
        'nama' => 'Merpati',
        'Eksekutif' => 1200000,
        'Bisnis'    => 800000,
        'Ekonomi'   => 400000
    ],
    'BTV' => [
        'nama' => 'Batavia',
        'Eksekutif' => 1000000,
        'Bisnis'    => 700000,
        'Ekonomi'   => 300000
    ]
];

// inisialisasi supaya tidak muncul error jika belum ada input
$nama = $namaPesawat = $kelas = $kode = '';
$hargaTiket = $jumlah = $totalBayar = 0; // angka default 0

// Jika form dikirim (tombol "Pesan" ditekan), jalankan blok ini
if (isset($_POST['simpan'])) {

    // ambil input dari form, gunakan default jika tidak ada
    $nama   = $_POST['nama'] ?? '';
    $kode   = $_POST['kode'] ?? '';
    $kelas  = $_POST['kelas'] ?? '';
    $jumlah = (int)($_POST['jumlah'] ?? 0);

    // cari data maskapai di array $harga
    if (isset($harga[$kode])) {
        // nama maskapai untuk ditampilkan
        $namaPesawat = $harga[$kode]['nama'];
        // harga sesuai kelas yang dipilih
        $hargaTiket  = $harga[$kode][$kelas] ?? 0;
        // hitung total bayar
        $totalBayar  = $hargaTiket * $jumlah;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemesanan Tiket Pesawat</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .navbar {
            background: white;
            border-bottom: 1px solid #ddd;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }

        .navbar-end {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info {
            font-size: 13px;
            color: #666;
        }

        .user-info strong {
            color: #333;
        }

        .btn-logout {
            padding: 8px 12px;
            background: #f44336;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-logout:hover {
            background: #d32f2f;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 20px;
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-title {
            font-size: 26px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }

        .page-subtitle {
            font-size: 13px;
            color: #777;
        }

        .container {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 20px;
        }

        .card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .card-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 18px;
        }

        /* Form */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #333;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 9px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
            font-family: Arial, sans-serif;
            background: white;
            color: #333;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #4CAF50;
            background: #f9f9f9;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
        }

        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: Arial, sans-serif;
        }

        .btn-primary {
            background: #4CAF50;
            color: white;
        }

        .btn-primary:hover {
            background: #45a049;
        }

        .btn-secondary {
            background: #f5f5f5;
            color: #333;
            border: 1px solid #ddd;
        }

        .btn-secondary:hover {
            background: #efefef;
        }

        /* Summary */
        .summary-card {
            background: #f9f9f9;
            border: 1px solid #ddd;
            padding: 18px;
            border-radius: 6px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
        }

        .summary-item:last-of-type {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .summary-label {
            color: #666;
            font-weight: 500;
        }

        .summary-value {
            color: #333;
            font-weight: 500;
            text-align: right;
            max-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .summary-total {
            background: white;
            border-top: 2px solid #ddd;
            padding-top: 12px;
            margin-top: 12px;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            font-weight: bold;
        }

        /* Success Message */
        .success-message {
            background: #e8f5e9;
            border: 1px solid #4CAF50;
            border-left: 4px solid #4CAF50;
            padding: 12px;
            border-radius: 4px;
            margin-top: 20px;
            font-size: 13px;
            color: #2e7d32;
        }

        .success-details {
            font-weight: 500;
        }

        .success-total {
            margin-top: 4px;
            font-weight: bold;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .navbar-end {
                gap: 8px;
            }

            .navbar-brand {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .main-content {
                padding: 15px;
            }

            .card {
                padding: 15px;
            }

            .page-title {
                font-size: 20px;
            }

            .navbar {
                flex-wrap: wrap;
                gap: 10px;
            }

            .user-info {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">✈️ Sistem Tiket</div>
        <div class="navbar-end">
            <div class="user-info">
                Login: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
            </div>
            <a href="?logout=1" class="btn-logout">Logout</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">Pemesanan Tiket Pesawat</h1>
            <p class="page-subtitle">Isi form untuk memesan tiket penerbangan</p>
        </div>

        <div class="container">
            <!-- Form -->
            <form id="tiketForm" method="post" class="card">
                <h2 class="card-title">Formulir Pemesanan</h2>

                <div class="form-group">
                    <label for="nama">Nama Penumpang</label>
                    <input 
                        id="nama" 
                        name="nama" 
                        type="text" 
                        value="<?= htmlspecialchars($nama) ?>" 
                        required
                    >
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kode">Maskapai</label>
                        <select id="kode" name="kode" required>
                            <option value="">Pilih maskapai</option>
                            <option value="GRD" <?= ($kode=='GRD')? 'selected':'' ?>>Garuda Indonesia</option>
                            <option value="MPT" <?= ($kode=='MPT')? 'selected':'' ?>>Merpati</option>
                            <option value="BTV" <?= ($kode=='BTV')? 'selected':'' ?>>Batavia</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kelas Penerbangan</label>
                        <select name="kelas" required>
                            <option value="">Pilih kelas</option>
                            <option value="Eksekutif" <?= ($kelas=='Eksekutif')? 'selected':'' ?>>Eksekutif</option>
                            <option value="Bisnis" <?= ($kelas=='Bisnis')? 'selected':'' ?>>Bisnis</option>
                            <option value="Ekonomi" <?= ($kelas=='Ekonomi')? 'selected':'' ?>>Ekonomi</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah Penumpang</label>
                    <input 
                        id="jumlah" 
                        name="jumlah" 
                        type="number" 
                        min="1"
                        max="9"
                        value="<?= $jumlah? htmlspecialchars($jumlah):'' ?>"
                        required
                    >
                </div>

                <div class="form-actions">
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <button type="submit" name="simpan" class="btn btn-primary">Lanjut Pembayaran</button>
                </div>
            </form>

            <!-- Summary -->
            <div class="summary-card">
                <h2 class="card-title">Ringkasan Pesanan</h2>

                <div class="summary-item">
                    <span class="summary-label">Nama</span>
                    <span class="summary-value" id="s_nama">-</span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Maskapai</span>
                    <span class="summary-value" id="s_maskapai">-</span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Kelas</span>
                    <span class="summary-value" id="s_kelas">-</span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Penumpang</span>
                    <span class="summary-value" id="s_jumlah">0</span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Harga/Tiket</span>
                    <span class="summary-value" id="s_harga">-</span>
                </div>

                <div class="summary-total">
                    <span>Total Bayar</span>
                    <span id="s_total">Rp 0</span>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        <?php if (isset($_POST['simpan'])) { ?>
            <div class="success-message">
                <div class="success-details">
                    ✓ Pesanan berhasil diproses!
                    <div class="success-total">Total: Rp <?= number_format($totalBayar) ?></div>
                </div>
            </div>
        <?php } ?>
    </div>

    <script>
        const HARGA = <?= json_encode($harga, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
        const el = id => document.getElementById(id);

        function fmt(n){
            return 'Rp ' + (n||0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.')
        }

        function compute(){
            const kode = (el('kode')||{}).value || '';
            const jumlah = parseInt(el('jumlah').value) || 0;
            const nama = el('nama').value || '-';
            const kelas = (document.querySelector('select[name=kelas]')||{}).value || '';

            el('s_nama').textContent = nama;
            el('s_jumlah').textContent = jumlah || '0';
            el('s_kelas').textContent = kelas || '-';

            if(kode && kelas && HARGA[kode]){
                const hargaTiket = HARGA[kode][kelas] || 0;
                el('s_maskapai').textContent = HARGA[kode].nama;
                el('s_harga').textContent = fmt(hargaTiket);
                el('s_total').textContent = fmt(hargaTiket * jumlah);
            } else {
                el('s_maskapai').textContent = '-';
                el('s_harga').textContent = '-';
                el('s_total').textContent = fmt(0);
            }
        }

        document.addEventListener('input', function(e){
            if(['nama','kode','jumlah'].includes(e.target.id) || e.target.name==='kelas') compute();
        });

        document.addEventListener('DOMContentLoaded', compute);
        const formEl = document.getElementById('tiketForm');
        if(formEl) formEl.addEventListener('reset', ()=> setTimeout(compute,0));
    </script>
</body>
</html>