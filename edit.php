
<?php
session_start();
require_once 'koneksi.php';

// Fungsi untuk mengamankan output
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Ambil ID barang dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil data barang berdasarkan ID
$query = mysqli_prepare($conn, "SELECT * FROM barang WHERE id_barang = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$barang = mysqli_fetch_assoc($result);

if (!$barang) {
    header("Location: index.php");
    exit;
}

$errors = [];

// Proses ketika form disimpan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_barang = trim($_POST['kode_barang'] ?? '');
    $nama_barang = trim($_POST['nama_barang'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $jumlah = trim($_POST['jumlah'] ?? '');
    $kondisi = trim($_POST['kondisi'] ?? '');
    $lokasi = trim($_POST['lokasi'] ?? '');
    $tanggal_pengadaan = trim($_POST['tanggal_pengadaan'] ?? '');

    // Validasi
    if (
        $kode_barang === '' ||
        $nama_barang === '' ||
        $kategori === '' ||
        $jumlah === '' ||
        $kondisi === '' ||
        $lokasi === ''
    ) {
        $errors[] = "Semua data wajib diisi kecuali tanggal pengadaan.";
    }

    if ($jumlah !== '' && (!ctype_digit($jumlah))) {
        $errors[] = "Jumlah barang harus berupa angka bulat.";
    }

    if (empty($errors)) {
        // Periksa kode barang agar tidak sama dengan barang lain
        $cek = mysqli_prepare(
            $conn,
            "SELECT id_barang FROM barang WHERE kode_barang = ? AND id_barang != ?"
        );
        mysqli_stmt_bind_param($cek, "si", $kode_barang, $id);
        mysqli_stmt_execute($cek);

        $hasilCek = mysqli_stmt_get_result($cek);

        if (mysqli_num_rows($hasilCek) > 0) {
            $errors[] = "Kode barang sudah digunakan oleh barang lain.";
        }
    }

    if (empty($errors)) {
        $tanggalDB = $tanggal_pengadaan === '' ? null : $tanggal_pengadaan;
        $jumlah = (int) $jumlah;

        $update = mysqli_prepare(
            $conn,
            "UPDATE barang SET
                kode_barang = ?,
                nama_barang = ?,
                kategori = ?,
                jumlah = ?,
                kondisi = ?,
                lokasi = ?,
                tanggal_pengadaan = ?
             WHERE id_barang = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "sssisssi",
            $kode_barang,
            $nama_barang,
            $kategori,
            $jumlah,
            $kondisi,
            $lokasi,
            $tanggalDB,
            $id
        );

        if (mysqli_stmt_execute($update)) {
            $_SESSION['success'] = "Data barang berhasil diperbarui!";
            header("Location: index.php");
            exit;
        } else {
            $errors[] = "Gagal memperbarui data barang.";
        }
    }

    // Pertahankan data yang sudah diketik jika validasi gagal
    $barang = [
        'id_barang' => $id,
        'kode_barang' => $kode_barang,
        'nama_barang' => $nama_barang,
        'kategori' => $kategori,
        'jumlah' => $jumlah,
        'kondisi' => $kondisi,
        'lokasi' => $lokasi,
        'tanggal_pengadaan' => $tanggal_pengadaan
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - Inventaris Organisasi</title>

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
        <h1>Edit Barang</h1>
        <p class="subtitle">
            Perbarui informasi barang inventaris organisasi.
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

        <form action="edit.php?id=<?= e($id) ?>" method="post">

            <div class="form-group">
                <label for="kode_barang">Kode Barang</label>
                <input type="text" id="kode_barang" name="kode_barang"
                    value="<?= e($barang['kode_barang']) ?>" required>
            </div>

            <div class="form-group">
                <label for="nama_barang">Nama Barang</label>
                <input type="text" id="nama_barang" name="nama_barang"
                    value="<?= e($barang['nama_barang']) ?>" required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <?php foreach (['Elektronik', 'Perlengkapan Kantor', 'Peralatan Kegiatan', 'Furnitur', 'Lainnya'] as $kategori): ?>
                        <option value="<?= e($kategori) ?>"
                            <?= $barang['kategori'] === $kategori ? 'selected' : '' ?>>
                            <?= e($kategori) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah Barang</label>
                <input type="number" id="jumlah" name="jumlah"
                    min="0" value="<?= e($barang['jumlah']) ?>" required>
            </div>

            <div class="form-group">
                <label for="kondisi">Kondisi Barang</label>
                <select id="kondisi" name="kondisi" required>
                    <?php foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $kondisi): ?>
                        <option value="<?= e($kondisi) ?>"
                            <?= $barang['kondisi'] === $kondisi ? 'selected' : '' ?>>
                            <?= e($kondisi) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi Penyimpanan</label>
                <input type="text" id="lokasi" name="lokasi"
                    value="<?= e($barang['lokasi']) ?>" required>
            </div>

            <div class="form-group">
                <label for="tanggal_pengadaan">Tanggal Pengadaan</label>
                <input type="date" id="tanggal_pengadaan"
                    name="tanggal_pengadaan"
                    value="<?= e($barang['tanggal_pengadaan'] ?? '') ?>">
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-save">
                    Simpan Perubahan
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
