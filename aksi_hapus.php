<?php
// ========================================
// FILE: aksi_hapus.php
// ========================================

include 'config/koneksi.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    $query_get = "SELECT nama_hewan FROM hewan WHERE id = '$id'";
    $result = mysqli_query($koneksi, $query_get);
    $hewan = mysqli_fetch_assoc($result);
    $nama_hewan = $hewan['nama_hewan'];

    $query = "DELETE FROM hewan WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        $pesan = urlencode("Data hewan '$nama_hewan' berhasil dihapus!");
        header("Location: index.php?status=success&pesan=$pesan");
    } else {
        $pesan = urlencode("Gagal menghapus data: " . mysqli_error($koneksi));
        header("Location: index.php?status=error&pesan=$pesan");
    }
} else {
    header('Location: index.php');
}

mysqli_close($koneksi);
exit();
