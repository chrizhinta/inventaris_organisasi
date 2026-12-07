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

        <?php $errors = session()->getFlashdata('errors'); ?>

        <?php if (!empty($errors)): ?>
            <div class="errors">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('barang/update/' . $barang['id_barang']) ?>"
              method="post">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="kode_barang">Kode Barang</label>
                <input type="text" id="kode_barang" name="kode_barang"
                    value="<?= esc(old('kode_barang', $barang['kode_barang'])) ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="nama_barang">Nama Barang</label>
                <input type="text" id="nama_barang" name="nama_barang"
                    value="<?= esc(old('nama_barang', $barang['nama_barang'])) ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <?php $kategoriTerpilih = old('kategori', $barang['kategori']); ?>
                <select id="kategori" name="kategori" required>
                    <?php foreach (['Elektronik', 'Perlengkapan Kantor', 'Peralatan Kegiatan', 'Furnitur', 'Lainnya'] as $kategori): ?>
                        <option value="<?= esc($kategori) ?>"
                            <?= $kategoriTerpilih === $kategori ? 'selected' : '' ?>>
                            <?= esc($kategori) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="jumlah">Jumlah Barang</label>
                <input type="number" id="jumlah" name="jumlah"
                    min="0"
                    value="<?= esc(old('jumlah', $barang['jumlah'])) ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="kondisi">Kondisi Barang</label>
                <?php $kondisiTerpilih = old('kondisi', $barang['kondisi']); ?>
                <select id="kondisi" name="kondisi" required>
                    <?php foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $kondisi): ?>
                        <option value="<?= esc($kondisi) ?>"
                            <?= $kondisiTerpilih === $kondisi ? 'selected' : '' ?>>
                            <?= esc($kondisi) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi Penyimpanan</label>
                <input type="text" id="lokasi" name="lokasi"
                    value="<?= esc(old('lokasi', $barang['lokasi'])) ?>"
                    required>
            </div>

            <div class="form-group">
                <label for="tanggal_pengadaan">Tanggal Pengadaan</label>
                <input type="date" id="tanggal_pengadaan"
                    name="tanggal_pengadaan"
                    value="<?= esc(old('tanggal_pengadaan', $barang['tanggal_pengadaan'] ?? '')) ?>">
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-save">
                    Simpan Perubahan
                </button>

                <a href="<?= site_url('barang') ?>" class="btn btn-back">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
</body>
</html>