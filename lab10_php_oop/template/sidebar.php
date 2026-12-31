<nav>
<?php if (Auth::check()): ?>
    <a href="?route=dashboard/index">Dashboard</a>
    <a href="?route=artikel/index">Artikel</a>
    <?php if (Auth::admin()): ?><a href="?route=user/index">Pengguna</a><?php endif; ?>
    <a href="?route=auth/logout">Logout (<?= htmlspecialchars($_SESSION["user"]["role"] ?? "") ?>)</a>
<?php else: ?>
    <a href="?route=auth/login">Login</a>
    <a href="?route=auth/register">Register</a>
<?php endif; ?>
</nav>
