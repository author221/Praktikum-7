<?php
require_once 'koneksi.php';
require_once 'includes\helper.php';

function cariBarang(PDO $pdo, string $kataKunci): array
{
    $statement = $pdo->prepare(
        "SELECT id, nama_barang, kategori, harga, stok
         FROM alat_tulis
         WHERE nama_barang LIKE :kata_kunci
         ORDER BY nama_barang ASC"
    );
    $statement->execute([
        'kata_kunci' => '%' . $kataKunci . '%',
    ]);

    return $statement->fetchAll();
}

$kataKunci = trim($_GET['q'] ?? '');
$hasilPencarian = $kataKunci === '' ? [] : cariBarang($pdo, $kataKunci);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cari Alat Tulis Kantor</title>
</head>
<body>
    <h1>Cari Barang</h1>

    <form method="get" action="">
        <label for="q">Nama barang:</label>
        <input type="search" id="q" name="q" value="<?= e($kataKunci) ?>">
        <button type="submit">Cari</button>
    </form>

    <p><a href="index.php">Kembali ke daftar barang</a></p>

    <?php if ($kataKunci !== ''): ?>
        <h2>Hasil pencarian untuk “<?= e($kataKunci) ?>”</h2>
        <?php if (count($hasilPencarian) === 0): ?>
            <p>Barang tidak ditemukan.</p>
        <?php else: ?>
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
                    <?php foreach ($hasilPencarian as $index => $barang): ?>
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
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>