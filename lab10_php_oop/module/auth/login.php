
<?php
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    require_once __DIR__ . '/../../class/Database.php';

    $db = new Database();
    $user = $db->findUserByEmail($email);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        header('Location: index.php?route=dashboard/index');
        exit;
    } else {
        $pesan = 'Email atau password salah.';
    }
}
?>

<h2>Login</h2>

<?php if ($pesan !== ''): ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>

<form method="POST">
<?= Auth::field() ?>
    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Login</button>
</form>

<p>Belum punya akun?
    <a href="index.php?route=auth/register">Register</a>
</p>
