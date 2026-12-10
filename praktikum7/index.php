<?php
require_once 'koneksi.php';
require_once 'includes\helper.php';

$statement  = $pdo->query("SELECT id, nama_barang, kategori, harga, stok FROM alat_tulis ORDER BY nama_barang ASC");
$daftarBarang = $statement->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Alat Tulis Kantor</title>
</head>
<body>
    <h1>Daftar Inventaris Alat Tulis Kantor</h1>

    <?php if (isset($_GET['sukses'])): ?>
        <p style="color: green;">Barang baru berhasil ditambahkan!</p>
    <?php endif; ?>

    <p><a href="tambah.php">+ Tambah Barang Baru</a></p>
    <p><a href="cari.php">Cari Barang</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarBarang as $index => $barang): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= e($barang['nama_barang']) ?></td>
                    <td><?= e($barang['kategori']) ?></td>
                    <td>Rp <?= number_format((float)$barang['harga'], 0, ',', '.') ?></td>
                    <td><?= e((string)$barang['stok']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>