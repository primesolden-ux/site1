<?php
require_once __DIR__ . '/../../../core/Model.php';

class Product extends Model {
    protected $table = 'products';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function getFeaturedProducts() {
        $stmt = $this->db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.status = 'active' 
            ORDER BY p.created_at DESC 
            LIMIT 12
        ");
        return $stmt->fetchAll();
    }
    
    public function getByCategory($categoryId) {
        $stmt = $this->db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.category_id = ? AND p.status = 'active'
        ", [$categoryId]);
        return $stmt->fetchAll();
    }
}
?>