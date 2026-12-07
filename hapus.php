
<?php
session_start();
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if (!$id) {
        $_SESSION['error'] = "ID barang tidak valid.";
        header("Location: index.php");
        exit;
    }

    $query = mysqli_prepare(
        $conn,
        "DELETE FROM barang WHERE id_barang = ?"
    );

    mysqli_stmt_bind_param($query, "i", $id);

    if (mysqli_stmt_execute($query)) {
        if (mysqli_stmt_affected_rows($query) > 0) {
            $_SESSION['success'] = "Data barang berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Data barang tidak ditemukan.";
        }
    } else {
        $_SESSION['error'] = "Gagal menghapus data barang.";
    }

    header("Location: index.php");
    exit;
}

header("Location: index.php");
exit;
?>
