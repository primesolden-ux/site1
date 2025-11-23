<?php
require_once '../../../core/Controller.php';

class SearchController extends Controller {
    
    public function globalSearch() {
        $query = $_GET['q'] ?? '';
        
        if (empty($query)) {
            $this->json([]);
            return;
        }
        
        $results = [
            'products' => $this->searchProducts($query),
            'spare_parts' => $this->searchSpareParts($query)
        ];
        
        $this->json($results);
    }
    
    private function searchProducts($query) {
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT id, name, sku, 'product' as type 
            FROM products 
            WHERE (name LIKE ? OR sku LIKE ?) AND status = 'active'
            LIMIT 5
        ", ["%{$query}%", "%{$query}%"]);
        
        return $stmt->fetchAll();
    }
    
    private function searchSpareParts($query) {
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT oem_number, name, 'spare_part' as type 
            FROM spare_parts 
            WHERE oem_number LIKE ? OR name LIKE ?
            LIMIT 5
        ", ["%{$query}%", "%{$query}%"]);
        
        return $stmt->fetchAll();
    }
}
?>