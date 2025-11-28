<?php

include 'config/koneksi.php';

if (isset($_POST['submit'])) {
    $nama_hewan = mysqli_real_escape_string($koneksi, $_POST['nama_hewan']);
    $jenis_hewan = mysqli_real_escape_string($koneksi, $_POST['jenis_hewan']);
    $umur = mysqli_real_escape_string($koneksi, $_POST['umur']);
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $kondisi = mysqli_real_escape_string($koneksi, $_POST['kondisi']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $query = "INSERT INTO hewan (nama_hewan, jenis_hewan, umur, status, kondisi, keterangan) 
              VALUES ('$nama_hewan', '$jenis_hewan', '$umur', '$status', '$kondisi', '$keterangan')";

    if (mysqli_query($koneksi, $query)) {
        $pesan = urlencode("Data hewan '$nama_hewan' berhasil ditambahkan!");
        header("Location: index.php?status=success&pesan=$pesan");
    } else {
        $pesan = urlencode("Gagal menambahkan data: " . mysqli_error($koneksi));
        header("Location: index.php?status=error&pesan=$pesan");
    }
} else {
    header('Location: tambah.php');
}

mysqli_close($koneksi);
exit();
?>