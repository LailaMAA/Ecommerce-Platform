<?php
class Product {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll($limit = 12) {
        $query = "SELECT p.*, c.nom AS categorie_nom 
                  FROM produits p 
                  LEFT JOIN categories c ON p.categorie_id = c.id 
                  WHERE p.actif = TRUE 
                  ORDER BY p.id DESC 
                  LIMIT :limit";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function getById($id) {
        $query = "SELECT p.*, c.nom AS categorie_nom 
                  FROM produits p 
                  LEFT JOIN categories c ON p.categorie_id = c.id 
                  WHERE p.id = :id AND p.actif = TRUE";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByCategory($category_id) {
        $query = "SELECT p.*, c.nom AS categorie_nom 
                  FROM produits p 
                  LEFT JOIN categories c ON p.categorie_id = c.id 
                  WHERE p.categorie_id = :category_id AND p.actif = TRUE 
                  ORDER BY p.id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function search($search) {
        $search = '%' . $search . '%';
        $query = "SELECT p.*, c.nom AS categorie_nom 
                  FROM produits p 
                  LEFT JOIN categories c ON p.categorie_id = c.id 
                  WHERE (p.nom LIKE :search OR p.description LIKE :search) AND p.actif = TRUE 
                  ORDER BY p.id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':search', $search, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt;
    }
}
?>