<!DOCTYPE html>
<html>
<head>
    <title>Form User</title>
</head>

<style>
    body { text-align: center; }
    table { margin: auto; }
</style>

<body>

<h1><?= isset($user) ? 'Edit User ✏️' : 'Tambah User ➕' ?></h1>

<form method="POST" action="index.php?action=<?= isset($user) ? 'user_update&id=' . $user['id'] : 'user_store' ?>">
    
    <label>Nama:</label><br>
    <input type="text" name="name" 
        value="<?= isset($user) ? htmlspecialchars($user['name']) : '' ?>" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" 
        value="<?= isset($user) ? htmlspecialchars($user['email']) : '' ?>" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" 
        placeholder="Isi jika ingin ubah password"><br><br>

    <button type="submit">Simpan 💾</button>
</form>

<br>
<a href="index.php?action=user_index">⬅ Kembali</a>

</body>
</html>