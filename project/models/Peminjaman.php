<?php
require_once "config/Database.php";

class Peminjaman {
    private $conn;
    private $table = "peminjaman";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT p.*, a.nama_anggota, b.judul 
                  FROM " . $this->table . " p
                  JOIN anggota a ON p.id_anggota = a.id
                  JOIN buku b ON p.id_buku = b.id";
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

    public function create($id_anggota, $id_buku, $tanggal_pinjam) {
        // Default status 'Dipinjam'
        $query = "INSERT INTO " . $this->table . " (id_anggota, id_buku, tanggal_pinjam, status) VALUES (:id_anggota, :id_buku, :tanggal_pinjam, 'Dipinjam')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_anggota', $id_anggota);
        $stmt->bindParam(':id_buku', $id_buku);
        $stmt->bindParam(':tanggal_pinjam', $tanggal_pinjam);
        return $stmt->execute();
    }

    public function update($id, $id_anggota, $id_buku, $tanggal_pinjam, $tanggal_kembali, $status) {
        $query = "UPDATE " . $this->table . " SET id_anggota=:id_anggota, id_buku=:id_buku, tanggal_pinjam=:tanggal_pinjam, tanggal_kembali=:tanggal_kembali, status=:status WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':id_anggota', $id_anggota);
        $stmt->bindParam(':id_buku', $id_buku);
        $stmt->bindParam(':tanggal_pinjam', $tanggal_pinjam);
        
        // Handle null tanggal_kembali
        if(empty($tanggal_kembali)) $tanggal_kembali = null;
        $stmt->bindParam(':tanggal_kembali', $tanggal_kembali);
        
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
