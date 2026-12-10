<?php
require_once 'koneksi.php';
require_once 'includes\helper.php';

$errors      = [];
$nama_barang = "";
$kategori    = "";
$harga       = "";
$stok        = "0";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_barang = trim($_POST["nama_barang"] ?? "");
    $kategori    = trim($_POST["kategori"] ?? "");
    $harga       = trim($_POST["harga"] ?? "");
    $stok        = trim($_POST["stok"] ?? "0");

    if ($nama_barang === "") {
        $errors["nama_barang"] = "Nama barang wajib diisi.";
    }
    if ($kategori === "") {
        $errors["kategori"] = "Kategori wajib diisi.";
    }
    if ($harga === "" || !is_numeric($harga) || (float)$harga < 0) {
        $errors["harga"] = "Harga harus berupa angka ≥ 0.";
    }
    if ($stok !== "" && !ctype_digit($stok)) {
        $errors["stok"] = "Stok harus berupa bilangan bulat ≥ 0.";
    }

    if (count($errors) === 0) {
        $statement = $pdo->prepare(
            "INSERT INTO alat_tulis (nama_barang, kategori, harga, stok)
             VALUES (:nama_barang, :kategori, :harga, :stok)"
        );
        $statement->execute([
            "nama_barang" => $nama_barang,
            "kategori"    => $kategori,
            "harga"       => (float)$harga,
            "stok"        => $stok === "" ? 0 : (int)$stok,
        ]);

        header("Location: index.php?sukses=1");
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tambah Alat Tulis Kantor</title>
</head>
<body>
    <h1>Tambah Alat Tulis Kantor</h1>
    <form method="post" action="">
        <p>
            <label>Nama Barang:<br>
                <input type="text" name="nama_barang" value="<?= e($nama_barang) ?>">
            </label>
            <span style="color: red;"><?= e($errors["nama_barang"] ?? "") ?></span>
        </p>
        <p>
            <label>Kategori:<br>
                <input type="text" name="kategori" placeholder="Contoh: Alat Tulis / Kertas" value="<?= e($kategori) ?>">
            </label>
            <span style="color: red;"><?= e($errors["kategori"] ?? "") ?></span>
        </p>
        <p>
            <label>Harga (Rp):<br>
                <input type="number" step="0.01" name="harga" value="<?= e($harga) ?>">
            </label>
            <span style="color: red;"><?= e($errors["harga"] ?? "") ?></span>
        </p>
        <p>
            <label>Stok:<br>
                <input type="number" name="stok" value="<?= e($stok) ?>">
            </label>
            <span style="color: red;"><?= e($errors["stok"] ?? "") ?></span>
        </p>
        <button type="submit">Simpan Barang</button>
        <a href="index.php">Kembali</a>
    </form>
</body>
</html>