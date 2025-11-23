<?php
require_once __DIR__ . '/../../../core/Model.php';

class SupplierOffer extends Model {
    protected $table = 'supplier_offers';
    
    public function getOffers($sparePartId) {
        $stmt = $this->db->query("
            SELECT so.*, s.name as supplier_name 
            FROM supplier_offers so 
            LEFT JOIN suppliers s ON so.supplier_id = s.id 
            WHERE so.spare_part_id = ? 
            ORDER BY so.price ASC
        ", [$sparePartId]);
        
        return $stmt->fetchAll();
    }
    
    public function refreshOffers($sparePartId) {
        return $this->getOffers($sparePartId);
    }
}
?>