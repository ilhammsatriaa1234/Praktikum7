<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$kataKunci = trim($_GET["nama"] ?? "");
$hasilMenu = [];

if ($kataKunci !== "") {
    $stmt = $pdo->prepare(
        "SELECT id, nama, kategori, harga, stok
         FROM menu
         WHERE nama LIKE :nama
         ORDER BY nama"
    );
    $stmt->execute(["nama" => "%" . $kataKunci . "%"]);
    $hasilMenu = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pencarian Menu Kedai Cemal Cemil</title>
</head>
<body>
    <h1>Hasil Pencarian Menu</h1>
    <p><a href="index.php">&larr; Kembali ke Daftar Menu</a></p>

    <form action="cari.php" method="GET">
        <label for="nama">Nama menu:</label>
        <input type="text" id="nama" name="nama" value="<?= e($kataKunci) ?>" required>
        <button type="submit">Cari</button>
    </form>

    <br>

    <?php if ($kataKunci === ""): ?>
        <p>Masukkan nama menu yang ingin dicari.</p>
    <?php elseif (count($hasilMenu) > 0): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hasilMenu as $menu): ?>
                    <tr>
                        <td><?= e($menu["id"]) ?></td>
                        <td><?= e($menu["nama"]) ?></td>
                        <td><?= e($menu["kategori"]) ?></td>
                        <td><?= rupiah($menu["harga"]) ?></td>
                        <td><?= e($menu["stok"]) ?></td>
                        <td><a href="detail.php?id=<?= e($menu["id"]) ?>">Lihat</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Menu yang dicari tidak ditemukan.</p>
    <?php endif; ?>
</body>
</html>
