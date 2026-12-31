<?php
require_once __DIR__ . "/../../class/Database.php";
$db = new Database();
$id = (int) ($_GET["id"] ?? 0);
$u = $db->getUserById($id);
if (!$u) { echo "<p>Pengguna tidak ditemukan.</p>"; return; }
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $role = ($_POST["role"] ?? "") === "admin" ? "admin" : "user";
    if ($id === (int) $_SESSION["user"]["id"]) $role = "admin";
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama atau email tidak valid.";
    } else {
        try {
            $db->updateUser($id, $nama, $email, $role);
            header("Location: ?route=user/index"); exit;
        } catch (Throwable $e) { $pesan = "Gagal menyimpan. Email mungkin sudah dipakai."; }
    }
}
?>
<h2>Ubah Pengguna</h2>
<p><?= htmlspecialchars($pesan) ?></p>
<form method="post">
<?= Auth::field() ?>
<label>Nama</label><input type="text" name="nama" value="<?= htmlspecialchars($u["nama"]) ?>" required>
<label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($u["email"]) ?>" required>
<label>Role</label><select name="role"><option value="user">User</option><option value="admin" <?= $u["role"] === "admin" ? "selected" : "" ?>>Admin</option></select>
<button type="submit">Simpan</button>
</form>
