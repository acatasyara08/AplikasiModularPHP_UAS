
<?php
require_once __DIR__ . "/../../class/Database.php";
require_once __DIR__ . "/../../class/Form.php";

$form = new Form("?route=user/tambah", "Simpan Pengguna");

$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("email", "Email", "text", [], true);

$form->addField("password", "Password (min. 8)", "password", [], true);
$form->addField("role", "Role", "select", ["user" => "User", "admin" => "Admin"], true, "user");

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");

    $password = $_POST["password"] ?? "";
    $role = ($_POST["role"] ?? "") === "admin" ? "admin" : "user";

    if ($nama === "" || $email === "" || strlen($password) < 8) {

        $pesan = "Semua data wajib diisi!";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Format email tidak valid!";

    } else {

        try {
            $db = new Database();

            $hasil = $db->insertUser($nama, $email, $password, $role);

            $db->close();

            if ($hasil) {
                echo "<script>
                    alert('Pengguna berhasil ditambahkan!');
                    window.location.href = '?route=user/index';
                </script>";
                exit;
            } else {
                $pesan = "Gagal menambahkan pengguna.";
            }

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada database.";
        }
    }
}
?>

<h2>Tambah Pengguna</h2>

<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<?php
$form->displayForm();
?>

<br>
<a href="?route=user/index">Kembali ke Daftar Pengguna</a>
