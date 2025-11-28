<?php

include 'config/koneksi.php';

if (isset($_POST['submit'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $nama_hewan = mysqli_real_escape_string($koneksi, $_POST['nama_hewan']);
    $jenis_hewan = mysqli_real_escape_string($koneksi, $_POST['jenis_hewan']);
    $umur = mysqli_real_escape_string($koneksi, $_POST['umur']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $kondisi = mysqli_real_escape_string($koneksi, $_POST['kondisi']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $query = "UPDATE hewan SET 
              nama_hewan = '$nama_hewan',
              jenis_hewan = '$jenis_hewan',
              umur = '$umur',
              status = '$status',
              kondisi = '$kondisi',
              keterangan = '$keterangan'
              WHERE id = '$id'";

    if (mysqli_query($koneksi, $query)) {
        $pesan = urlencode("Data hewan '$nama_hewan' berhasil diperbarui!");
        header("Location: index.php?status=success&pesan=$pesan");
    } else {
        $pesan = urlencode("Gagal memperbarui data: " . mysqli_error($koneksi));
        header("Location: index.php?status=error&pesan=$pesan");
    }
} else {
    header('Location: index.php');
}

mysqli_close($koneksi);
exit();
?>
