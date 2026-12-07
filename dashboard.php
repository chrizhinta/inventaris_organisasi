
<?php
session_start();
require_once 'koneksi.php';

// Fungsi untuk mengamankan output
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Menghitung total data barang
$queryTotal = mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang");
$totalBarang = mysqli_fetch_assoc($queryTotal)['total'] ?? 0;

// Menghitung total stok barang
$queryStok = mysqli_query($conn, "SELECT SUM(jumlah) AS total FROM barang");
$totalStok = mysqli_fetch_assoc($queryStok)['total'] ?? 0;

// Menghitung barang dengan kondisi baik
$queryBaik = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM barang WHERE kondisi = 'Baik'"
);
$barangBaik = mysqli_fetch_assoc($queryBaik)['total'] ?? 0;

// Menghitung barang dengan kondisi rusak
$queryRusak = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM barang WHERE kondisi <> 'Baik'"
);
$barangRusak = mysqli_fetch_assoc($queryRusak)['total'] ?? 0;

// Mengambil 5 data barang terbaru
$queryTerbaru = mysqli_query(
    $conn,
    "SELECT * FROM barang ORDER BY id_barang DESC LIMIT 5"
);

$barangTerbaru = [];

if ($queryTerbaru) {
    while ($row = mysqli_fetch_assoc($queryTerbaru)) {
        $barangTerbaru[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Inventaris Organisasi</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #1e293b;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 235px;
            height: 100vh;
            background: #172554;
            color: white;
            padding: 28px 18px;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            font-size: 19px;
            font-weight: bold;
            margin-bottom: 38px;
            line-height: 1.5;
        }

        .menu {
            display: block;
            color: #dbeafe;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            transition: background 0.2s ease;
        }

        .menu.active,
        .menu:hover {
            background: #2563eb;
            color: white;
        }

        .logout-form {
            display: block;
            width: 100%;
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #334155;
        }

        .logout-button {
            display: block;
            width: 100%;
            padding: 13px 15px;
            border: none;
            border-radius: 8px;
            background: #991b1b;
            color: white;
            text-align: left;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .logout-button:hover {
            background: #b91c1c;
        }

        /* KONTEN UTAMA */
        .main {
            margin-left: 235px;
            width: calc(100% - 235px);
            min-width: 0;
            padding: 32px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 27px;
        }

        .header p {
            margin: 0;
            color: #64748b;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 12px 17px;
            border-radius: 8px;
            font-size: 14px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        /* KARTU RINGKASAN */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .card {
            display: block;
            background: white;
            color: inherit;
            text-decoration: none;
            padding: 23px;
            border-radius: 13px;
            box-shadow: 0 3px 12px #0f172a0b;
            border: 1px solid #e2e8f0;
            min-width: 0;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px #0f172a18;
        }

        .card-label {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .card-number {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .card-note {
            color: #64748b;
            font-size: 12px;
        }

        .blue {
            border-top: 4px solid #2563eb;
        }

        .green {
            border-top: 4px solid #16a34a;
        }

        .red {
            border-top: 4px solid #dc2626;
        }

        /* PANEL BARANG TERBARU */
        .panel {
            width: 100%;
            min-width: 0;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 12px #0f172a0b;
        }

        .panel h2 {
            font-size: 19px;
            margin: 0 0 20px;
        }

        /* TABEL */
        .table-wrap {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
        }

        .table-wrap table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        .table-wrap th,
        .table-wrap td {
            text-align: left;
            padding: 14px 16px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            white-space: nowrap;
        }

        .table-wrap th {
            background: #f8fafc;
            color: #475569;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .baik {
            color: #166534;
            background: #dcfce7;
        }

        .rusak {
            color: #9a3412;
            background: #ffedd5;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        /* RESPONSIF */
        @media (max-width: 1100px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .main {
                padding: 24px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                overflow: visible;
            }

            .brand {
                margin-bottom: 20px;
            }

            .main {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 23px;
            }

            .panel {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand">
            INVENTARIS<br>
            ORGANISASI
        </div>

        <a href="dashboard.php" class="menu active">
            🏠 Dashboard
        </a>

        <a href="index.php" class="menu">
            📦 Data Barang
        </a>

        <form action="logout.php" method="post" class="logout-form">
            <button type="submit" class="logout-button">
                ↪ Logout
            </button>
        </form>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <div class="header">
            <div>
                <h1>Dashboard</h1>
                <p>Ringkasan data inventaris organisasi.</p>
            </div>

            <a href="tambah.php" class="btn">
                + Tambah Barang
            </a>
        </div>

        <!-- KARTU RINGKASAN -->
        <div class="cards">

            <a href="index.php?filter=jenis" class="card blue">
                <div class="card-label">Jenis Barang</div>
                <div class="card-number">
                    <?= number_format($totalBarang) ?>
                </div>
                <div class="card-note">
                    Klik untuk melihat semua barang →
                </div>
            </a>

            <a href="index.php?filter=stok" class="card green">
                <div class="card-label">Total Stok</div>
                <div class="card-number">
                    <?= number_format($totalStok) ?>
                </div>
                <div class="card-note">
                    Klik untuk melihat barang dengan stok →
                </div>
            </a>

            <a href="index.php?filter=baik" class="card green">
                <div class="card-label">Kondisi Baik</div>
                <div class="card-number">
                    <?= number_format($barangBaik) ?>
                </div>
                <div class="card-note">
                    Klik untuk melihat barang kondisi baik →
                </div>
            </a>

            <a href="index.php?filter=rusak" class="card red">
                <div class="card-label">Perlu Diperhatikan</div>
                <div class="card-number">
                    <?= number_format($barangRusak) ?>
                </div>
                <div class="card-note">
                    Klik untuk melihat barang rusak →
                </div>
            </a>

        </div>

        <!-- TABEL BARANG TERBARU -->
        <section class="panel">

            <h2>Barang Terbaru</h2>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Lokasi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($barangTerbaru)): ?>
                            <?php $no = 1; ?>

                            <?php foreach ($barangTerbaru as $b): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= e($b['kode_barang']) ?></td>
                                    <td><?= e($b['nama_barang']) ?></td>
                                    <td><?= e($b['kategori']) ?></td>
                                    <td><?= e($b['jumlah']) ?></td>
                                    <td>
                                        <?php if ($b['kondisi'] === 'Baik'): ?>
                                            <span class="status baik">
                                                <?= e($b['kondisi']) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="status rusak">
                                                <?= e($b['kondisi']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($b['lokasi']) ?></td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada data barang.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

    </main>

</body>
</html>
