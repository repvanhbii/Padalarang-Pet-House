<?php
$enum_jenis = ['Mamalia', 'Aves', 'Reptil', 'Amfibi'];
$enum_status = ['Sudah vaksin', 'Belum vaksin'];
$enum_kondisi = ['Sehat', 'Sakit'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Data Hewan Baru</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Tambah Data Hewan Baru</h2>

        <form action="aksi_tambah.php" method="POST">

            <p><a href="index.php">← Kembali ke Daftar Hewan</a></p>
            <label for="nama_hewan"><b>Nama Hewan</b></label>
            <input type="text" placeholder="Masukkan Nama Hewan" name="nama_hewan" required>

            <label for="jenis_hewan"><b>Jenis Hewan</b></label>
            <select name="jenis_hewan" required>
                <option value="">-- Pilih Jenis --</option>
                <?php foreach ($enum_jenis as $jenis) : ?>
                    <option value="<?= $jenis; ?>"><?= $jenis; ?></option>
                <?php endforeach; ?>
            </select>

            <label for="umur"><b>Umur</b></label>
            <input type="text" placeholder="Contoh: 2 tahun atau 6 bulan" name="umur">

            <label for="status"><b>Status</b></label>
            <select name="status" required>
                <option value="">-- Pilih Status --</option>
                <?php foreach ($enum_status as $status) : ?>
                    <option value="<?= $status; ?>"><?= $status; ?></option>
                <?php endforeach; ?>
            </select>

            <label for="kondisi"><b>Kondisi</b></label>
            <select name="kondisi" required>
                <option value="">-- Pilih Kondisi --</option>
                <?php foreach ($enum_kondisi as $kondisi) : ?>
                    <option value="<?= $kondisi; ?>"><?= $kondisi; ?></option>
                <?php endforeach; ?>
            </select>

            <label for="keterangan"><b>Keterangan</b></label>
            <textarea name="keterangan" placeholder="Informasi tambahan"></textarea>

            <input type="submit" name="submit" value="Simpan Data">
        </form>
    </div>

</body>

</html>