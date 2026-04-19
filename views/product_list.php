<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
</head>

<style>
    body { text-align: center; }
    table { margin: auto; }
</style>

<body>

<h1>Daftar Produk 🛒</h1>

<a href="index.php?action=home">🏠 Beranda</a><br><br>
<a href="index.php?action=create">➕ Tambah Produk</a><br><br>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Aksi ⚙️</th>
    </tr>

    <?php foreach ($products as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= htmlspecialchars($p['price']) ?></td>
        <td>
            <a href="index.php?action=edit&id=<?= $p['id'] ?>">Edit ✏️</a>
            <a href="index.php?action=delete&id=<?= $p['id'] ?>" 
               onclick="return confirm('Yakin mau hapus? 😭')">Hapus 🗑️</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>