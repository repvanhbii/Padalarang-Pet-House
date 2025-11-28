<?php

include 'config/koneksi.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : '';
$filter_jenis = isset($_GET['jenis']) ? mysqli_real_escape_string($koneksi, $_GET['jenis']) : '';

$status = isset($_GET['status']) ? $_GET['status'] : '';
$pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';

$enum_jenis = ['Mamalia', 'Aves', 'Reptil', 'Amfibi'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Data Hewan - Padalarang Pet House</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .notification {
            max-width: 1200px;
            margin: 20px auto;
            padding: 15px 20px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.4s ease, fadeOut 0.3s ease 4.7s forwards;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .notification::before {
            font-size: 24px;
        }

        .notification.success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .notification.success::before {
            content: "✓";
        }

        .notification.error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .notification.error::before {
            content: "✕";
        }

        .notification.info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }

        .notification.info::before {
            content: "ℹ";
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }

        .notification .close-btn {
            margin-left: auto;
            cursor: pointer;
            font-size: 20px;
            font-weight: bold;
            color: inherit;
            opacity: 0.7;
            transition: opacity 0.2s;
        }

        .notification .close-btn:hover {
            opacity: 1;
        }
    </style>
</head>

<body>
    <h1>Data Hewan Padalarang Pet House</h1>

    <?php if ($status && $pesan): ?>
        <div class="notification <?= htmlspecialchars($status); ?>" id="notification">
            <span><?= htmlspecialchars($pesan); ?></span>
            <span class="close-btn" onclick="closeNotification()">×</span>
        </div>
    <?php endif; ?>

    <form method="GET" action="" class="search-container">
        <input type="text"
            name="search"
            placeholder="🔍 Cari berdasarkan nama hewan..."
            value="<?= htmlspecialchars($search); ?>">

        <select name="jenis" onchange="this.form.submit()">
            <option value="">🐾 Semua Jenis</option>
            <?php foreach ($enum_jenis as $jenis): ?>
                <option value="<?= $jenis; ?>" <?= ($filter_jenis == $jenis) ? 'selected' : ''; ?>>
                    <?= $jenis; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Cari</button>
        <?php if ($search || $filter_jenis): ?>
            <a href="index.php" class="clear-btn">✕ Reset</a>
        <?php endif; ?>
    </form>
    <p><a href="tambah.php">+ Tambah Data Hewan Baru</a></p>

    <?php if ($search || $filter_jenis): ?>
        <div class="search-info">
            📋
            <?php if ($search && $filter_jenis): ?>
                Hasil pencarian "<strong><?= htmlspecialchars($search); ?></strong>" dengan filter jenis: <strong><?= htmlspecialchars($filter_jenis); ?></strong>
            <?php elseif ($search): ?>
                Hasil pencarian untuk: <strong>"<?= htmlspecialchars($search); ?>"</strong>
            <?php elseif ($filter_jenis): ?>
                Menampilkan jenis: <strong><?= htmlspecialchars($filter_jenis); ?></strong>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Hewan</th>
                <th>Jenis Hewan</th>
                <th>Umur</th>
                <th>Status</th>
                <th>Kondisi</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $conditions = [];

            if ($search) {
                $conditions[] = "(nama_hewan LIKE '%$search%' 
                                OR jenis_hewan LIKE '%$search%' 
                                OR status LIKE '%$search%' 
                                OR kondisi LIKE '%$search%' 
                                OR keterangan LIKE '%$search%' 
                                OR umur LIKE '%$search%')";
            }

            if ($filter_jenis) {
                $conditions[] = "jenis_hewan = '$filter_jenis'";
            }

            if (count($conditions) > 0) {
                $where = "WHERE " . implode(" AND ", $conditions);
                $query = "SELECT * FROM hewan $where ORDER BY id ASC";
            } else {
                $query = "SELECT * FROM hewan ORDER BY id ASC";
            }

            $result = mysqli_query($koneksi, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($hewan = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td data-label='ID'>" . htmlspecialchars($hewan['id']) . "</td>";
                    echo "<td data-label='Nama Hewan'>" . htmlspecialchars($hewan['nama_hewan']) . "</td>";
                    echo "<td data-label='Jenis Hewan'>" . htmlspecialchars($hewan['jenis_hewan']) . "</td>";
                    echo "<td data-label='Umur'>" . htmlspecialchars($hewan['umur']) . "</td>";
                    echo "<td data-label='Status'>" . htmlspecialchars($hewan['status']) . "</td>";
                    echo "<td data-label='Kondisi'>" . htmlspecialchars($hewan['kondisi']) . "</td>";
                    echo "<td data-label='Keterangan'>" . htmlspecialchars($hewan['keterangan']) . "</td>";
                    echo "<td data-label='Aksi'>";
                    echo "<a href='edit.php?id=" . $hewan['id'] . "'>Edit</a> | ";
                    echo "<a href='aksi_hapus.php?id=" . $hewan['id'] . "' onclick=\"return confirm('Yakin ingin menghapus data " . htmlspecialchars($hewan['nama_hewan']) . "?')\">Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                if ($search || $filter_jenis) {
                    echo "<tr><td colspan='8'>Tidak ada data yang sesuai dengan kriteria pencarian</td></tr>";
                } else {
                    echo "<tr><td colspan='8'>Tidak ada data hewan.</td></tr>";
                }
            }
            ?>
        </tbody>
    </table>

    <script>
        if (window.location.search.includes('status=') || window.location.search.includes('pesan=')) {
            var url = new URL(window.location);
            url.searchParams.delete('status');
            url.searchParams.delete('pesan');

            window.history.replaceState({}, document.title, url.pathname + url.search);
        }

        setTimeout(function() {
            var notification = document.getElementById('notification');
            if (notification) {
                notification.style.display = 'none';
            }
        }, 5000);

        function closeNotification() {
            document.getElementById('notification').style.display = 'none';
        }
    </script>

    <?php
    mysqli_close($koneksi);
    ?>
</body>

</html>