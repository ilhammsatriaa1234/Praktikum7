<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$errors = [];
$nama = "";
$kategori = "Minuman";
$harga = "";
$stok = "0";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $kategori = $_POST["kategori"] ?? "Minuman";
    $harga = trim($_POST["harga"] ?? "");
    $stok = trim($_POST["stok"] ?? "0");

    if ($nama === "") {
        $errors[] = "Nama menu wajib diisi.";
    }
    if (!in_array($kategori, ["Minuman", "Makanan"], true)) {
        $errors[] = "Kategori menu tidak valid.";
    }
    if ($harga === "" || filter_var($harga, FILTER_VALIDATE_INT) === false || (int)$harga < 0) {
        $errors[] = "Harga harus berupa angka 0 atau lebih.";
    }
    if ($stok === "" || filter_var($stok, FILTER_VALIDATE_INT) === false || (int)$stok < 0) {
        $errors[] = "Stok harus berupa angka 0 atau lebih.";
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare(
            "INSERT INTO menu (nama, kategori, harga, stok)
             VALUES (:nama, :kategori, :harga, :stok)"
        );
        $stmt->execute([
            "nama" => $nama,
            "kategori" => $kategori,
            "harga" => (int)$harga,
            "stok" => (int)$stok
        ]);

        header("Location: index.php?sukses=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Menu Kedai Cemal Cemil</title>
</head>
<body>
    <h1>Tambah Menu Baru</h1>
    <p><a href="index.php">&larr; Kembali ke Daftar Menu</a></p>

    <?php if (count($errors) > 0): ?>
        <ul>
            <?php foreach ($errors as $pesan): ?>
                <li><?= e($pesan) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="POST" action="tambah.php">
        <p>
            <label>Nama Menu:<br>
                <input type="text" name="nama" value="<?= e($nama) ?>" required>
            </label>
        </p>
        <p>
            <label>Kategori:<br>
                <select name="kategori" required>
                    <option value="Minuman" <?= $kategori === "Minuman" ? "selected" : "" ?>>Minuman</option>
                    <option value="Makanan" <?= $kategori === "Makanan" ? "selected" : "" ?>>Makanan</option>
                </select>
            </label>
        </p>
        <p>
            <label>Harga:<br>
                <input type="number" name="harga" min="0" value="<?= e($harga) ?>" required>
            </label>
        </p>
        <p>
            <label>Stok:<br>
                <input type="number" name="stok" min="0" value="<?= e($stok) ?>" required>
            </label>
        </p>
        <button type="submit">Simpan Menu</button>
    </form>
</body>
</html>
