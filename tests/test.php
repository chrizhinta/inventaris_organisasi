
<?php

function validasiBarang($nama, $jumlah, $lokasi) {
    if (empty(trim($nama)) || empty(trim($lokasi))) {
        return false;
    }

    if (!is_numeric($jumlah) || $jumlah < 1) {
        return false;
    }

    return true;
}

$pengujian = [
    "Data barang valid" => validasiBarang("Laptop", 5, "Sekretariat") === true,
    "Nama barang kosong" => validasiBarang("", 5, "Sekretariat") === false,
    "Nama barang hanya spasi" => validasiBarang("   ", 5, "Sekretariat") === false,
    "Jumlah barang nol" => validasiBarang("Laptop", 0, "Sekretariat") === false,
    "Jumlah barang negatif" => validasiBarang("Laptop", -2, "Sekretariat") === false,
    "Jumlah barang bukan angka" => validasiBarang("Laptop", "abc", "Sekretariat") === false,
    "Lokasi barang kosong" => validasiBarang("Laptop", 5, "") === false,
    "Lokasi barang hanya spasi" => validasiBarang("Laptop", 5, "   ") === false
];

$gagal = 0;

echo "HASIL PENGUJIAN OTOMATIS\n";
echo "========================\n";

foreach ($pengujian as $nama => $hasil) {
    if ($hasil) {
        echo "[LULUS] $nama\n";
    } else {
        echo "[GAGAL] $nama\n";
        $gagal++;
    }
}

echo "========================\n";
echo "Total pengujian: " . count($pengujian) . "\n";
echo "Pengujian gagal: $gagal\n";

exit($gagal > 0 ? 1 : 0);
