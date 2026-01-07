<?php
class Product {
    private $db;
    
    public function __construct($database) {
        $this->db = $database;
    }
    
    public function getAll($limit = null) {
        $sql = "SELECT * FROM products WHERE status = 1 ORDER BY id DESC";
        if ($limit) {
            $sql .= " LIMIT " . (int)$limit;
        }
        return $this->db->fetchAll($sql);
    }
    
    public function getById($id) {
        return $this->db->fetchOne("SELECT * FROM products WHERE id = ?", [$id]);
    }
    
    public function getFeatured() {
        return $this->db->fetchAll("SELECT * FROM products WHERE featured = 1 AND status = 1 LIMIT 6");
    }
    
    public function search($keyword) {
        return $this->db->fetchAll(
            "SELECT * FROM products WHERE (name LIKE ? OR description LIKE ?) AND status = 1",
            ["%$keyword%", "%$keyword%"]
        );
    }
}
?>

