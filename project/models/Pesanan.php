<?php
require_once "config/Database.php";

class Pesanan
{
    private $conn;
    private $table = "pesanan";

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT pes.*, pel.nama_pelanggan as nama_pelanggan, men.nama_menu as nama_menu FROM " . $this->table . " pes
            JOIN pelanggan pel ON pes.id_pelanggan = pel.id
            JOIN menu men ON pes.id_menu = men.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id',  $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($id_menu, $id_pelanggan, $jumlah)
    {
        $query = "INSERT INTO " . $this->table . " (id_menu, id_pelanggan, jumlah) VALUES (:id_menu, :id_pelanggan, :jumlah)";
        $stmt = $this->conn->prepare($query);
        // Bind parameters
        $stmt->bindParam(':id_menu', $id_menu);
        $stmt->bindParam(':id_pelanggan', $id_pelanggan);
        $stmt->bindParam(':jumlah', $jumlah);
        return $stmt->execute();
    }

    public function update($id, $id_menu, $id_pelanggan, $jumlah)
    {
        $query = "UPDATE " . $this->table . " SET id_menu = :id_menu, id_pelanggan = :id_pelanggan, jumlah = :jumlah WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        // Bind parameters
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':id_menu', $id_menu);
        $stmt->bindParam(':id_pelanggan', $id_pelanggan);
        $stmt->bindParam(':jumlah', $jumlah);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
