<?php
/**
 * File: hapus_alumni.php
 * Script untuk operasi DELETE (menghapus data)
 */
include 'koneksi.php';

// Pastikan parameter ID ada di URL
if (isset($_GET['id'])) {
    $id_alumni = mysqli_real_escape_string($koneksi, $_GET['id']);
    
    // Query DELETE
    $sql = "DELETE FROM alumni WHERE Id_Alumni = $id_alumni";
    
    if (mysqli_query($koneksi, $sql)) {
        // Jika sukses, kembali ke halaman utama dengan pesan
        header("Location: index.php?status=hapus_sukses");
    } else {
        // Jika gagal
        header("Location: index.php?status=hapus_gagal&error=" . urlencode(mysqli_error($koneksi)));
    }
    
} else {
    // Jika tidak ada ID, kembali ke halaman utama
    header("Location: index.php?status=id_not_found");
}

mysqli_close($koneksi);
exit();
?>