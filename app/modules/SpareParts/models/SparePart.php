<?php
require_once __DIR__ . '/../../../core/Model.php';

class SparePart extends Model {
    protected $table = 'spare_parts';
    
    public function search($query) {
        $stmt = $this->db->query("
            SELECT * FROM spare_parts 
            WHERE oem_number LIKE ? OR name LIKE ?
            ORDER BY 
                CASE 
                    WHEN oem_number = ? THEN 1
                    WHEN oem_number LIKE ? THEN 2
                    ELSE 3
                END
            LIMIT 50
        ", ["%{$query}%", "%{$query}%", $query, "{$query}%"]);
        
        return $stmt->fetchAll();
    }
    
    public function getByOem($oem) {
        $stmt = $this->db->query("SELECT * FROM spare_parts WHERE oem_number = ?", [$oem]);
        return $stmt->fetch();
    }
}
?>