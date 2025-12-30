<?php
class Reparasi {
    private $db;
    private $table = "reparasi";

    public function __construct($db) {
        $this->db = $db;
    }

    public function create($nama, $perangkat, $kerusakan, $biaya) {
        $stmt = $this->db->prepare("INSERT INTO $this->table (pelanggan, perangkat, kerusakan, biaya) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $nama, $perangkat, $kerusakan, $biaya);
        return $stmt->execute();
    }

    public function read() {
        return $this->db->query("SELECT * FROM $this->table ORDER BY id DESC");
    }

    public function show($id) {
        $stmt = $this->db->prepare("SELECT * FROM $this->table WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function update($id, $nama, $perangkat, $kerusakan, $biaya, $status) {
        $stmt = $this->db->prepare("UPDATE $this->table SET pelanggan=?, perangkat=?, kerusakan=?, biaya=?, status=? WHERE id=?");
        $stmt->bind_param("sssisi", $nama, $perangkat, $kerusakan, $biaya, $status, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM $this->table WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>