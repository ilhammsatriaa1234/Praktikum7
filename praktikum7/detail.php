<?php
require_once "koneksi.php";
require_once "includes/helper.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$menu = false;

if ($id !== false && $id !== null && $id > 0) {
    $stmt = $pdo->prepare("SELECT id, nama, kategori, harga, stok FROM menu WHERE id = :id");
    $stmt->execute(["id" => $id]);
    $menu = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Menu Kedai Cemal Cemil</title>
</head>
<body>
    <h1>Detail Menu</h1>
    <p><a href="index.php">&larr; Kembali ke Daftar Menu</a></p>

    <?php if ($menu !== false): ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr><th>ID</th><td><?= e($menu["id"]) ?></td></tr>
            <tr><th>Nama Menu</th><td><?= e($menu["nama"]) ?></td></tr>
            <tr><th>Kategori</th><td><?= e($menu["kategori"]) ?></td></tr>
            <tr><th>Harga</th><td><?= rupiah($menu["harga"]) ?></td></tr>
            <tr><th>Stok</th><td><?= e($menu["stok"]) ?></td></tr>
        </table>
    <?php else: ?>
        <p>Menu tidak ditemukan.</p>
    <?php endif; ?>
</body>
</html>
