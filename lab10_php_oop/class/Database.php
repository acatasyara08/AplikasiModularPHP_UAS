
<?php

class Database
{
    protected $conn;

    // Koneksi database
    public function __construct()
    {
        require __DIR__ . '/../config.php';

        $this->conn = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['db_name']
        );

        if ($this->conn->connect_error) {
            throw new Exception(
                'Koneksi database gagal: ' . $this->conn->connect_error
            );
        }

        $this->conn->set_charset('utf8mb4');
    }

    // Menampilkan semua artikel
    public function getAllArticles()
    {
        $result = $this->conn->query(
            "SELECT * FROM artikel ORDER BY id DESC"
        );

        if (!$result) {
            return [];
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Menambahkan artikel
    public function insertArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );

        if (!$stmt) {
            throw new Exception($this->conn->error);
        }

        $stmt->bind_param("ss", $judul, $isi);
        $berhasil = $stmt->execute();

        if (!$berhasil) {
            throw new Exception($stmt->error);
        }

        $stmt->close();

        return true;
    }

    // Mengambil artikel berdasarkan ID
    public function getArticleById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM artikel WHERE id = ?"
        );

        if (!$stmt) {
            throw new Exception($this->conn->error);
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $article = $result->fetch_assoc();

        $stmt->close();

        return $article;
    }

    // Mengubah artikel
    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );

        if (!$stmt) {
            throw new Exception($this->conn->error);
        }

        $stmt->bind_param("ssi", $judul, $isi, $id);
        $berhasil = $stmt->execute();

        $stmt->close();

        return $berhasil;
    }

    // Menghapus artikel
    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare(
            "DELETE FROM artikel WHERE id = ?"
        );

        if (!$stmt) {
            throw new Exception($this->conn->error);
        }

        $stmt->bind_param("i", $id);
        $berhasil = $stmt->execute();

        $stmt->close();

        return $berhasil;
    }

    // Mencari pengguna berdasarkan email
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM users WHERE email = ? LIMIT 1"
        );

        if (!$stmt) {
            throw new Exception($this->conn->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        return $user;
    }

    public function getAllUsers() {
        return $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }
    public function getUserById($id) {
        $s = $this->conn->prepare("SELECT id, nama, email, role FROM users WHERE id = ?");
        $s->bind_param("i", $id); $s->execute();
        return $s->get_result()->fetch_assoc();
    }
    public function insertUser($nama, $email, $password, $role) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $s = $this->conn->prepare("INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $s->bind_param("ssss", $nama, $email, $hash, $role);
        return $s->execute();
    }
    public function updateUser($id, $nama, $email, $role) {
        $s = $this->conn->prepare("UPDATE users SET nama = ?, email = ?, role = ? WHERE id = ?");
        $s->bind_param("sssi", $nama, $email, $role, $id);
        return $s->execute();
    }
    public function deleteUser($id) {
        $s = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $s->bind_param("i", $id);
        return $s->execute();
    }

    // Mengambil koneksi database
    public function getConnection()
    {
        return $this->conn;
    }

    // Menutup koneksi database
    public function close()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}

?>
