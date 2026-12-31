
<?php
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
session_start();
if (empty($_SESSION['user'])) {
    http_response_code(401);
    exit(json_encode(['success' => false, 'message' => 'Silakan login.']));
}

try {
    $db = new Database();
    $conn = $db->getConnection();

    // Membaca kata kunci
    $keyword = trim($_GET['keyword'] ?? $_GET['q'] ?? '');

    // Membaca halaman
    $page = max(1, (int) ($_GET['page'] ?? 1));

    $perPage = 10;
    $offset = ($page - 1) * $perPage;

    $like = '%' . $keyword . '%';

    // Menghitung total artikel
    $countSql = "
        SELECT COUNT(*) AS total
        FROM artikel
        WHERE judul LIKE ? OR isi LIKE ?
    ";

    $countStmt = $conn->prepare($countSql);
    $countStmt->bind_param("ss", $like, $like);
    $countStmt->execute();

    $total = (int) $countStmt
        ->get_result()
        ->fetch_assoc()['total'];

    $countStmt->close();

    // Mengambil artikel
    $dataSql = "
        SELECT id, judul, isi
        FROM artikel
        WHERE judul LIKE ? OR isi LIKE ?
        ORDER BY id ASC
        LIMIT ? OFFSET ?
    ";

    $dataStmt = $conn->prepare($dataSql);
    $dataStmt->bind_param(
        "ssii",
        $like,
        $like,
        $perPage,
        $offset
    );

    $dataStmt->execute();

    $result = $dataStmt->get_result();

    $articles = [];

    while ($row = $result->fetch_assoc()) {
        $articles[] = $row;
    }

    $dataStmt->close();

    $totalPages = (int) ceil($total / $perPage);

    echo json_encode([
        'success' => true,
        'data' => $articles,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);

    $db->close();

} catch (Throwable $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan saat mengambil data.'
    ]);
}
?>
