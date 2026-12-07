
<?php
session_start();
require_once 'koneksi.php';

// Fungsi untuk mengamankan output
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Ambil filter dari URL
$filterAktif = $_GET['filter'] ?? '';
$filter = in_array($filterAktif, ['jenis', 'stok', 'baik', 'rusak'], true)
    ? $filterAktif
    : '';

// Menentukan query berdasarkan filter
switch ($filter) {
    case 'jenis':
        $sql = "SELECT * FROM barang ORDER BY kategori ASC, nama_barang ASC";
        break;

    case 'stok':
        $sql = "SELECT * FROM barang ORDER BY jumlah DESC, nama_barang ASC";
        break;

    case 'baik':
        $sql = "SELECT * FROM barang WHERE kondisi = 'Baik' ORDER BY id_barang DESC";
        break;

    case 'rusak':
        $sql = "SELECT * FROM barang WHERE kondisi <> 'Baik' ORDER BY id_barang DESC";
        break;

    default:
        $sql = "SELECT * FROM barang ORDER BY id_barang DESC";
        break;
}

// Jalankan query
$result = mysqli_query($conn, $sql);

if (!$result) {
    die('Gagal mengambil data barang: ' . e(mysqli_error($conn)));
}

$barang = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Ambil pesan notifikasi
$pesanSukses = $_SESSION['success'] ?? '';
$pesanError = $_SESSION['error'] ?? '';

unset($_SESSION['success']);
unset($_SESSION['error']);

// Judul berdasarkan filter
$judul = [
    'jenis' => 'Daftar Jenis Barang',
    'stok'  => 'Daftar Total Stok',
    'baik'  => 'Daftar Barang Kondisi Baik',
    'rusak' => 'Daftar Barang Perlu Diperhatikan'
];

$judulHalaman = $judul[$filter] ?? 'Daftar Inventaris';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Organisasi</title>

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
            max-width: 1400px;
            margin: auto;
        }

        h1 {
            margin-bottom: 8px;
        }

        .subtitle {
            color: #687385;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #0000000d;
            overflow-x: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .topbar h2 {
            margin: 0;
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 9px 14px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            font-family: Arial, sans-serif;
            transition: background 0.2s;
        }

        .btn-add {
            background: #176b4d;
        }

        .btn-add:hover {
            background: #12563e;
        }

        .btn-edit {
            background: #2563eb;
        }

        .btn-edit:hover {
            background: #1d4ed8;
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-delete:hover {
            background: #b91c2c;
        }

        .btn-dashboard {
            background: #2563eb;
            padding: 10px 18px;
            border-radius: 8px;
        }

        .btn-dashboard:hover {
            background: #1d4ed8;
        }

        .btn-print {
            background: #15803d;
            padding: 10px 18px;
            border-radius: 8px;
        }

        .btn-print:hover {
            background: #166534;
        }

        .message {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
        }

        .errors {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th, td {
            padding: 13px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #f0f4f2;
            white-space: nowrap;
        }

        td {
            vertical-align: middle;
        }

        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        .empty {
            text-align: center;
            color: #687385;
            padding: 30px;
        }

        /* MODAL KONFIRMASI HAPUS */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15, 23, 42, 0.55);
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-box {
            width: 100%;
            max-width: 390px;
            background: #ffffff;
            padding: 28px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            animation: modalMasuk 0.2s ease-out;
        }

        .modal-icon {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            background: #fee2e2;
            color: #dc3545;
            font-size: 34px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .modal-box h3 {
            color: #263238;
            margin: 0 0 10px;
            font-size: 20px;
        }

        .modal-box p {
            color: #687385;
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 24px;
        }

        .modal-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .btn-cancel {
            background: #e5e7eb;
            color: #374151;
        }

        .btn-cancel:hover {
            background: #d1d5db;
        }

        @keyframes modalMasuk {
            from {
                opacity: 0;
                transform: translateY(8px) scale(0.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* PENGATURAN CETAK */
        @media print {
            @page {
                size: landscape;
                margin: 12mm;
            }

            body {
                background: white !important;
                padding: 0 !important;
                color: black !important;
                font-size: 11px;
            }

            .container {
                max-width: none;
                width: 100%;
            }

            .subtitle {
                margin-bottom: 15px;
            }

            .card {
                padding: 0;
                box-shadow: none;
                border-radius: 0;
                overflow: visible !important;
            }

            .toolbar,
            .topbar .btn-add,
            .actions,
            .modal-overlay,
            .message,
            .errors,
            form {
                display: none !important;
            }

            .topbar {
                margin-bottom: 12px;
            }

            table {
                width: 100% !important;
                min-width: 0 !important;
                border-collapse: collapse;
                table-layout: auto;
            }

            th, td {
                border: 1px solid #999 !important;
                padding: 7px !important;
                color: black !important;
                font-size: 10px !important;
                white-space: normal !important;
                overflow-wrap: anywhere;
            }

            th {
                background: #e5e7eb !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }

            h1, h2 {
                color: black !important;
            }

            .empty {
                text-align: center;
            }
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 16px;
            }

            .modal-box {
                padding: 24px 20px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Sistem Manajemen Inventaris Organisasi</h1>

    <p class="subtitle">
        Kelola data dan kondisi barang milik organisasi.
    </p>

    <div class="card">

        <div class="topbar">
            <h2><?= e($judulHalaman) ?></h2>

            <a href="tambah.php" class="btn btn-add">
                + Tambah Barang
            </a>
        </div>

        <!-- TOMBOL DASHBOARD DAN PRINT -->
        <div class="toolbar">

            <a href="dashboard.php" class="btn btn-dashboard">
                ← Dashboard
            </a>

            <button
                type="button"
                class="btn btn-print"
                onclick="window.print()">
                🖨️ Print Daftar Inventaris
            </button>

        </div>

        <!-- PESAN SUKSES -->
        <?php if ($pesanSukses !== ''): ?>
            <div class="message">
                <?= e($pesanSukses) ?>
            </div>
        <?php endif; ?>

        <!-- PESAN ERROR -->
        <?php if ($pesanError !== ''): ?>
            <div class="errors">
                <?= e($pesanError) ?>
            </div>
        <?php endif; ?>

        <?php
        if ($filter === 'jenis') {
            $jumlahKolom = 5;
        } elseif ($filter === 'rusak') {
            $jumlahKolom = 6;
        } elseif (in_array($filter, ['stok', 'baik'], true)) {
            $jumlahKolom = 5;
        } else {
            $jumlahKolom = 9;
        }
        ?>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Barang</th>

                    <?php if ($filter === 'jenis'): ?>

                        <th>Kategori Barang</th>
                        <th>Nama Barang</th>
                        <th>Tanggal Pengadaan</th>

                    <?php elseif ($filter === 'rusak'): ?>

                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Tanggal Pengadaan</th>

                    <?php elseif (in_array($filter, ['stok', 'baik'], true)): ?>

                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pengadaan</th>

                    <?php else: ?>

                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Kondisi</th>
                        <th>Lokasi</th>
                        <th>Tanggal Pengadaan</th>
                        <th>Aksi</th>

                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($barang)): ?>

                    <?php $i = 1; ?>

                    <?php foreach ($barang as $b): ?>

                        <tr>
                            <td><?= $i++ ?></td>

                            <td><?= e($b['kode_barang'] ?? '') ?></td>

                            <?php if ($filter === 'jenis'): ?>

                                <td><?= e($b['kategori'] ?? '') ?></td>

                                <td><?= e($b['nama_barang'] ?? '') ?></td>

                                <td>
                                    <?= !empty($b['tanggal_pengadaan'])
                                        ? e(date('d-m-Y', strtotime($b['tanggal_pengadaan'])))
                                        : '-' ?>
                                </td>

                            <?php elseif ($filter === 'rusak'): ?>

                                <td><?= e($b['nama_barang'] ?? '') ?></td>

                                <td><?= e($b['jumlah'] ?? '') ?></td>

                                <td><?= e($b['kondisi'] ?? '') ?></td>

                                <td>
                                    <?= !empty($b['tanggal_pengadaan'])
                                        ? e(date('d-m-Y', strtotime($b['tanggal_pengadaan'])))
                                        : '-' ?>
                                </td>

                            <?php elseif (in_array($filter, ['stok', 'baik'], true)): ?>

                                <td><?= e($b['nama_barang'] ?? '') ?></td>

                                <td><?= e($b['jumlah'] ?? '') ?></td>

                                <td>
                                    <?= !empty($b['tanggal_pengadaan'])
                                        ? e(date('d-m-Y', strtotime($b['tanggal_pengadaan'])))
                                        : '-' ?>
                                </td>

                            <?php else: ?>

                                <td><?= e($b['nama_barang'] ?? '') ?></td>

                                <td><?= e($b['kategori'] ?? '') ?></td>

                                <td><?= e($b['jumlah'] ?? '') ?></td>

                                <td><?= e($b['kondisi'] ?? '') ?></td>

                                <td><?= e($b['lokasi'] ?? '') ?></td>

                                <td>
                                    <?= !empty($b['tanggal_pengadaan'])
                                        ? e(date('d-m-Y', strtotime($b['tanggal_pengadaan'])))
                                        : '-' ?>
                                </td>

                                <td>
                                    <div class="actions">

                                        <a
                                            href="edit.php?id=<?= urlencode($b['id_barang']) ?>"
                                            class="btn btn-edit">
                                            Edit
                                        </a>

                                        <form
                                            action="hapus.php?id=<?= urlencode($b['id_barang']) ?>"
                                            method="post"
                                            class="form-hapus">

                                            <button
                                                type="button"
                                                class="btn btn-delete"
                                                onclick="bukaModalHapus(this.form)">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            <?php endif; ?>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="<?= $jumlahKolom ?>" class="empty">
                            Belum ada data barang.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div
    id="modalHapus"
    class="modal-overlay"
    role="dialog"
    aria-modal="true"
    aria-labelledby="judulModal"
    onclick="klikLatarModal(event)">

    <div class="modal-box">

        <div class="modal-icon">!</div>

        <h3 id="judulModal">Hapus Data Barang?</h3>

        <p>
            Apakah kamu yakin ingin menghapus data barang ini?
            Data yang dihapus tidak dapat dikembalikan.
        </p>

        <div class="modal-actions">

            <button
                type="button"
                class="btn btn-cancel"
                onclick="tutupModalHapus()">
                Batal
            </button>

            <button
                type="button"
                class="btn btn-delete"
                onclick="konfirmasiHapus()">
                Ya, Hapus
            </button>

        </div>
    </div>
</div>

<script>
    let formYangAkanDihapus = null;

    function bukaModalHapus(form) {
        formYangAkanDihapus = form;
        document.getElementById('modalHapus').style.display = 'flex';
    }

    function tutupModalHapus() {
        document.getElementById('modalHapus').style.display = 'none';
        formYangAkanDihapus = null;
    }

    function konfirmasiHapus() {
        if (formYangAkanDihapus) {
            formYangAkanDihapus.submit();
        }
    }

    function klikLatarModal(event) {
        if (event.target.id === 'modalHapus') {
            tutupModalHapus();
        }
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalHapus();
        }
    });
</script>

</body>
</html>
