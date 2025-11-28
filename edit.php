<?php

include 'config/koneksi.php';

$enum_jenis = ['Mamalia', 'Aves', 'Reptil', 'Amfibi'];
$enum_status = ['Sudah vaksin', 'Belum vaksin'];
$enum_kondisi = ['Sehat', 'Sakit'];

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id_hewan = mysqli_real_escape_string($koneksi, $_GET['id']);

$query = "SELECT * FROM hewan WHERE id = '$id_hewan'";
$result = mysqli_query($koneksi, $query);
$hewan = mysqli_fetch_assoc($result);

if (!$hewan) {
    echo "Data hewan tidak ditemukan!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Data Hewan</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <h2>Edit Data Hewan: <?= htmlspecialchars($hewan['nama_hewan']); ?></h2>
        <p><a href="index.php">← Kembali ke Daftar Hewan</a></p>

        <form action="aksi_edit.php" method="POST">
            <input type="hidden" name="id" value="<?= $hewan['id']; ?>">

            <label for="nama_hewan"><b>Nama Hewan</b></label>
            <input type="text" name="nama_hewan" value="<?= htmlspecialchars($hewan['nama_hewan']); ?>" required>

            <label for="jenis_hewan"><b>Jenis Hewan</b></label>
            <select name="jenis_hewan" required>
                <option value="">-- Pilih Jenis --</option>
                <?php foreach ($enum_jenis as $jenis) : ?>
                    <option value="<?= $jenis; ?>"
                        <?= ($jenis == $hewan['jenis_hewan']) ? 'selected' : ''; ?>>
                        <?= $jenis; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="umur"><b>Umur</b></label>
            <input placeholder="Contoh: 2 tahun atau 6 bulan" type="text" name="umur" value="<?= htmlspecialchars($hewan['umur']); ?>">

            <label for="status"><b>Status</b></label>
            <select name="status" required>
                <option value="">-- Pilih Status --</option>
                <?php foreach ($enum_status as $status) : ?>
                    <option value="<?= $status; ?>"
                        <?= ($status == $hewan['status']) ? 'selected' : ''; ?>>
                        <?= $status; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="kondisi"><b>Kondisi</b></label>
            <select name="kondisi" required>
                <option value="">-- Pilih Kondisi --</option>
                <?php foreach ($enum_kondisi as $kondisi) : ?>
                    <option value="<?= $kondisi; ?>"
                        <?= ($kondisi == $hewan['kondisi']) ? 'selected' : ''; ?>>
                        <?= $kondisi; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="keterangan"><b>Keterangan</b></label>
            <textarea placeholder="Informasi tambahan" name="keterangan"><?= htmlspecialchars($hewan['keterangan']); ?></textarea>

            <input type="submit" name="submit" value="Simpan Perubahan">

        </form>
    </div>

</body>

</html>

<?php mysqli_close($koneksi); ?>