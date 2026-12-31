
<?php
require_once __DIR__ . '/../../class/Database.php';

$pesan = '';
$berhasil = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $email === '' || $password === '') {
        $pesan = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Format email tidak valid.';
    } elseif (strlen($password) < 8) {
        $pesan = 'Password minimal 8 karakter.';
    } else {
        $db = new Database();
        $conn = $db->getConnection();

        $stmt = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $pesan = 'Email sudah terdaftar.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insert = $conn->prepare(
                "INSERT INTO users (nama, email, password_hash)
                 VALUES (?, ?, ?)"
            );

            $insert->bind_param("sss", $nama, $email, $hash);

            if ($insert->execute()) {
                $berhasil = true;
                $pesan = 'Registrasi berhasil! Silakan login.';
            } else {
                $pesan = 'Registrasi gagal. Silakan coba lagi.';
            }

            $insert->close();
        }

        $stmt->close();
        $db->close();
    }
}
?>

<h2>Register</h2>

<p><?= htmlspecialchars($pesan) ?></p>

<form method="POST">
<?= Auth::field() ?>
    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" minlength="8" required><br><br>

    <button type="submit">Daftar</button>
</form>

<p>
    Sudah punya akun?
    <a href="index.php?route=auth/login">Login</a>
</p>
