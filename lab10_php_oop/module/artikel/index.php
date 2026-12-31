
<?php
require_once __DIR__ . "/../../class/Database.php";

try {
    $db = new Database();
    $articles = $db->getAllArticles();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $articles = [];
    $pesan = "Gagal mengambil data artikel.";
}
?>

<h2>Daftar Artikel</h2>

<?php if (Auth::admin()): ?><a href="?route=artikel/tambah">Tambah Artikel</a><?php endif; ?>

<hr>

<h3>Cari Artikel</h3>

<input
    type="text"
    id="searchArtikel"
    placeholder="Cari judul artikel..."
>

<p id="statusArtikel">Memuat artikel...</p>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody id="daftarArtikel" data-admin="<?= (int) Auth::admin() ?>" data-csrf="<?= Auth::token() ?>">
        <tr>
            <td colspan="4">Memuat data...</td>
        </tr>
    </tbody>
</table>

<br>

<div id="paginationArtikel"></div>

<script src="assets/js/artikel-list.js"></script>
