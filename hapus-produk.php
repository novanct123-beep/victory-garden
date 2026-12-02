<?php
require_once 'config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $stmt_select = mysqli_prepare($conn, "SELECT gambar FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt_select, "i", $id);
    mysqli_stmt_execute($stmt_select);
    $result = mysqli_stmt_get_result($stmt_select);
    $produk = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt_select);

    $stmt_delete = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt_delete, "i", $id);
    mysqli_stmt_execute($stmt_delete);
    mysqli_stmt_close($stmt_delete);

    // Hapus file foto lokal yang diupload ke folder images/ jika bukan aset utama bawaan
    if ($produk && !empty($produk['gambar']) && str_starts_with($produk['gambar'], 'images/')) {
        $file_lokal = __DIR__ . '/' . $produk['gambar'];
        if (is_file($file_lokal)) {
            @unlink($file_lokal);
        }
    }
}

header("Location: kelola-produk.php?status=dihapus");
exit;