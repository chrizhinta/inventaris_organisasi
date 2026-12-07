
<?php
session_start();
require_once 'koneksi.php';

$errors = [];
$kode_barang = '';
$nama_barang = '';
$kategori = '';
$jumlah = '1';
$kondisi = 'Baik';
$lokasi = '';
$tanggal_pengadaan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil data dari form
    $kode_barang = trim($_POST['kode_barang'] ?? '');
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $jumlah = trim($_POST['jumlah'] ?? '1');
    $kondisi = trim($_POST['kondisi'] ?? 'Baik');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $tanggal_pengadaan = trim($_POST['tanggal_pengadaan'] ?? '');

    // Validasi data
    if ($kode_barang === '') {
        $errors[] = 'Kode barang wajib diisi.';
    }

    if ($nama_barang === '') {
        $errors[] = 'Nama barang wajib diisi.';
    }

    if ($kategori === '') {
        $errors[] = 'Kategori barang wajib dipilih.';
    }

    if ($jumlah === '' || !ctype_digit($jumlah)) {
        $errors[] = 'Jumlah barang harus berupa angka positif atau nol.';
    }

    if ($lokasi === '') {
        $errors[] = 'Lokasi penyimpanan wajib diisi.';
    }

    if ($errors === []) {

        // Periksa apakah kode barang sudah digunakan
        $cek = mysqli_prepare(
            $conn,
            "SELECT kode_barang FROM barang WHERE kode_barang = ?"
        );

        mysqli_stmt_bind_param($cek, "s", $kode_barang);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $errors[] = 'Kode barang sudah digunakan.';
        }

        mysqli_stmt_close($cek);
    }

    // Simpan data jika tidak ada kesalahan
    if ($errors === []) {

        $sql = "INSERT INTO barang
                (kode_barang, nama_barang, kategori, jumlah, kondisi, lokasi, tanggal_pengadaan)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        $jumlahInt = (int) $jumlah;
        $tanggalDB = $tanggal_pengadaan !== ''
            ? $tanggal_pengadaan
            : null;

        mysqli_stmt_bind_param(
            $stmt,
            "sssisss",
            $kode_barang,
            $nama_barang,
            $kategori,
            $jumlahInt,
            $kondisi,
            $lokasi,
            $tanggalDB
        );

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = 'Barang berhasil ditambahkan!';
            mysqli_stmt_close($stmt);

            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan barang: ' . mysqli_stmt_error($stmt);
        }

        mysqli_stmt_close($stmt);
    }
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Inventaris Organisasi</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #263238;
        }

        .container {
            max-width: 700px;
            margin: 20px auto;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
        }

        h1 {
            margin-top: 0;
        }

        .subtitle {
            color: #687385;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: 2px solid #a7d8c0;
            border-color: #176b4d;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-save {
            background: #176b4d;
            color: white;
        }

        .btn-back {
            background: #e5e7eb;
            color: #263238;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 30px;
            border-radius: 6px;
            margin-bottom: 18px;
        }
    </style>
</head>

<body>
<div class="container">
    <div class="card">

        <h1>Tambah Barang</h1>

        <p class="subtitle">
            Masukkan informasi barang milik organisasi.
        </p>

        <?php if (!empty($errors)): ?>
            <div class="errors">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="tambah.php" method="post">

            <div class="form-group">
                <label for="kode_barang">Kode Barang</label>
                <input
                    type="text"
                    id="kode_barang"
                    name="kode_barang"
                    value="<?= e($kode_barang) ?>"
                    placeholder="Contoh: ELK001"
                    required>
            </div>

            <div class="form-group">
                <label for="nama_barang">Nama Barang</label>
                <input
                    type="text"
                    id="nama_barang"
                    name="nama_barang"
                    value="<?= e($nama_barang) ?>"
                    placeholder="Contoh: Kamera"
                    required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori Barang</label>
                <select id="kategori" name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>

                    <?php
                    $daftarKategori = [
                        'Elektronik',
                        'Furniture',
                        'Alat Tulis Organisasi',
                        'Peralatan Kegiatan',
                        'Peralatan Olahraga',
                        'Peralatan Kebersihan'
                    ];
                    ?>

                    <?php foreach ($daftarKategori as $item): ?>
                        <option
                            value="<?= e($item) ?>"
                            <?= $kategori === $item ? 'selected' : '' ?>>
                            <?= e($item) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah Barang</label>
                <input
                    type="number"
                    id="jumlah"
                    name="jumlah"
                    min="0"
                    value="<?= e($jumlah) ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="kondisi">Kondisi Barang</label>
                <select id="kondisi" name="kondisi" required>

                    <option value="Baik"
                        <?= $kondisi === 'Baik' ? 'selected' : '' ?>>
                        Baik
                    </option>

                    <option value="Rusak Ringan"
                        <?= $kondisi === 'Rusak Ringan' ? 'selected' : '' ?>>
                        Rusak Ringan
                    </option>

                    <option value="Rusak Berat"
                        <?= $kondisi === 'Rusak Berat' ? 'selected' : '' ?>>
                        Rusak Berat
                    </option>

                </select>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi Penyimpanan</label>
                <input
                    type="text"
                    id="lokasi"
                    name="lokasi"
                    value="<?= e($lokasi) ?>"
                    placeholder="Contoh: Sekretariat Organisasi"
                    required>
            </div>

            <div class="form-group">
                <label for="tanggal_pengadaan">Tanggal Pengadaan</label>
                <input
                    type="date"
                    id="tanggal_pengadaan"
                    name="tanggal_pengadaan"
                    value="<?= e($tanggal_pengadaan) ?>">
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-save">
                    Simpan Barang
                </button>

                <a href="index.php" class="btn btn-back">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>
</body>
</html>
