<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$stmt = $pdo->query("SELECT id, nama, kategori, harga, stok FROM menu ORDER BY nama");
$daftarMenu = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Menu Kedai Cemal Cemil</title>
</head>
<body>
    <h1>Daftar Menu Kedai Cemal Cemil</h1>

    <?php if (isset($_GET["sukses"])): ?>
        <p><strong>Menu berhasil ditambahkan ke database!</strong></p>
    <?php endif; ?>

    <p><a href="tambah.php">+ Tambah Menu Baru</a></p>

    <form action="cari.php" method="GET">
        <label for="nama">Cari menu:</label>
        <input type="text" id="nama" name="nama" required>
        <button type="submit">Cari</button>
    </form>

    <br>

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
            <?php foreach ($daftarMenu as $menu): ?>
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
</body>
</html>
