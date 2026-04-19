<!DOCTYPE html>
<html>
<head>
    <title>Daftar User</title>
</head>

<style>
    body { text-align: center; }
    table { margin: auto; }
</style>

<body>

<h1>Daftar User 👤</h1>

<a href="index.php?action=home">🏠 Beranda</a><br><br>
<a href="index.php?action=user_create">➕ Tambah User</a><br><br>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi ⚙️</th>
    </tr>

    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['name']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td>
            <a href="index.php?action=user_edit&id=<?= $u['id'] ?>">Edit ✏️</a>
            <a href="index.php?action=user_delete&id=<?= $u['id'] ?>" 
               onclick="return confirm('Yakin hapus user ini? 😭')">Hapus 🗑️</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>