<?php
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

require_once __DIR__ . "/class/Auth.php";
session_start();
ob_start();

$path = isset($_GET["route"])
    ? trim($_GET["route"], "/")
    : "artikel/index";

$segments = array_values(
    array_filter(explode("/", $path))
);

$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";


$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"  => __DIR__ . "/module/artikel/hapus.php",

    "user/index"     => __DIR__ . "/module/user/index.php",
    "user/tambah"    => __DIR__ . "/module/user/tambah.php",
    "user/ubah"      => __DIR__ . "/module/user/ubah.php",
    "user/hapus"     => __DIR__ . "/module/user/hapus.php",

    "auth/login"     => __DIR__ . "/module/auth/login.php",
    "auth/register"  => __DIR__ . "/module/auth/register.php",
    "auth/logout"    => __DIR__ . "/module/auth/logout.php",

    "dashboard/index" => __DIR__ . "/module/dashboard/index.php"
];


$routeKey = $module . "/" . $page;

$public = ["auth/login", "auth/register"];
$adminOnly = ["artikel/tambah", "artikel/ubah", "artikel/hapus", "user/index", "user/tambah", "user/ubah", "user/hapus"];
if (!in_array($routeKey, $public) && !Auth::check()) {
    header("Location: " . $_SERVER["SCRIPT_NAME"] . "?route=auth/login");
    exit;
}
$post = $_SERVER["REQUEST_METHOD"] === "POST";
if (!isset($routes[$routeKey])) {
    http_response_code(404);
    echo "<h2>404 - Halaman tidak ditemukan</h2>";
} elseif (in_array($routeKey, $adminOnly) && !Auth::admin()) {
    http_response_code(403);
    echo "<h2>403 - Khusus admin</h2>";
} elseif (($post && !hash_equals(Auth::token(), $_POST["csrf"] ?? "")) || (!$post && str_ends_with($routeKey, "/hapus"))) {
    http_response_code(403);
    echo "<h2>Permintaan tidak valid</h2>";
} else {
    require $routes[$routeKey];
}
$content = ob_get_clean();
include __DIR__ . "/template/header.php";
echo $content;
include __DIR__ . "/template/footer.php";
