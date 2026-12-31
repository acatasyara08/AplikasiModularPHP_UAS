
<?php
if (!isset($_SESSION['user'])) {
    header('Location: index.php?route=auth/login');
    exit;
}

$user = $_SESSION['user'];
?>

<h2>Dashboard</h2>

<p>Selamat datang, 
    <?= htmlspecialchars($user['nama']) ?>!
</p>

<p>Anda berhasil login ke Aplikasi Modular PHP.</p>

<p>
    <a href="index.php?route=artikel/index">
        Lihat Daftar Artikel
    </a>
</p>

<p>
    <a href="index.php?route=auth/logout">
        Logout
    </a>
</p>
