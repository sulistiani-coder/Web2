<!DOCTYPE html>
<html>
<head>
    <title>Form Produk</title>
</head>

<style>
    body { text-align: center; }
    table { margin: auto; }
</style>

<body>

<h1><?= isset($product) ? 'Edit Produk ✏️' : 'Tambah Produk ➕' ?></h1>

<form method="POST" action="index.php?action=<?= isset($product) ? 'update&id=' . $product['id'] : 'store' ?>">
    
    <label>Nama Produk:</label><br>
    <input type="text" name="name" 
        value="<?= isset($product) ? htmlspecialchars($product['name']) : '' ?>" required><br><br>

    <label>Harga:</label><br>
    <input type="number" name="price" 
        value="<?= isset($product) ? htmlspecialchars($product['price']) : '' ?>" required><br><br>

    <button type="submit">Simpan 💾</button>
</form>

<br>
<a href="index.php?action=index">⬅ Kembali</a>

</body>
</html>