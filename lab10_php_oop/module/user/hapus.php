<?php
require_once __DIR__ . "/../../class/Database.php";
$id = (int) ($_GET["id"] ?? 0);
if ($id === (int) $_SESSION["user"]["id"]) { echo "<p>Tidak bisa menghapus akun sendiri.</p>"; return; }
$db = new Database();
$db->deleteUser($id);
header("Location: ?route=user/index"); exit;
