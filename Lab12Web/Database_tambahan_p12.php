<?php
/*
 * BUKAN file yang berdiri sendiri.
 * Salin SEMUA method di bawah ini ke dalam class Database di class/Database.php
 * (sebelum kurung kurawal penutup class "}"). Method dari Praktikum 10 dan 11
 * jangan dihapus. Method ini dipakai api/artikel.php supaya properti $conn
 * tidak perlu diakses langsung dari luar class (enkapsulasi tetap terjaga).
 *
 * Asumsi: tabel `artikel` punya kolom id, judul, isi.
 * Kalau nama tabel/kolom di project lu beda, sesuaikan query-nya.
 */

    public function getAllArticles()
    {
        $result = $this->conn->query(
            "SELECT id, judul, isi FROM artikel ORDER BY id DESC"
        );
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        return $data;
    }

    public function getArticleById($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi FROM artikel WHERE id = ? LIMIT 1"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function createArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $judul, $isi);
        return $stmt->execute() ? $stmt->insert_id : false;
    }

    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute() ? $stmt->affected_rows : false;
    }
