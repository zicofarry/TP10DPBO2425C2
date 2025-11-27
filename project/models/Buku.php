<?php
require_once "config/Database.php";

class Buku {
    private $conn;
    private $table = "buku";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        // JOIN biar nama kategori muncul
        $query = "SELECT b.*, k.nama_kategori FROM " . $this->table . " b JOIN kategori k ON b.id_kategori = k.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($judul, $penulis, $penerbit, $id_kategori) {
        $query = "INSERT INTO " . $this->table . " (judul, penulis, penerbit, id_kategori) VALUES (:judul, :penulis, :penerbit, :id_kategori)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':judul', $judul);
        $stmt->bindParam(':penulis', $penulis);
        $stmt->bindParam(':penerbit', $penerbit);
        $stmt->bindParam(':id_kategori', $id_kategori);
        return $stmt->execute();
    }

    public function update($id, $judul, $penulis, $penerbit, $id_kategori) {
        $query = "UPDATE " . $this->table . " SET judul=:judul, penulis=:penulis, penerbit=:penerbit, id_kategori=:id_kategori WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':judul', $judul);
        $stmt->bindParam(':penulis', $penulis);
        $stmt->bindParam(':penerbit', $penerbit);
        $stmt->bindParam(':id_kategori', $id_kategori);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
