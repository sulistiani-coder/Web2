<style>
    body { text-align: center; }
    table { margin: auto; }
</style>

<h2>Login 🔐</h2>

<form method="POST" action="index.php?action=login">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
</form>

<?php if (isset($_GET['error'])): ?>
<p style="color:red;">Email atau password salah 😭</p>
<?php endif; ?>