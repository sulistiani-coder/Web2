<?php include 'config/auth.php'; ?>

<style>
    body { text-align: center; }
    table { margin: auto; }
</style>

<h2>Welcome <?php echo htmlspecialchars($_SESSION['user']); ?> 👋</h2>

<a href="index.php?action=logout">Logout 🚪</a>

<h1>MVC PHP 🚀</h1>

<p>Silahkan pilih menu dibawah ini : </p>
<p><a href="index.php?action=index">◇ Manajemen Produk 🛒 </a>  
<a href="index.php?action=user_index">◇ Manajemen User 👤</a></p>
