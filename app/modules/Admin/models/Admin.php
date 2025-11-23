<?php
require_once '../../../core/Model.php';

class Admin extends Model {
    
    public function getAllProducts() {
        $stmt = $this->db->query("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            ORDER BY p.created_at DESC
        ");
        return $stmt->fetchAll();
    }
    
    public function getProduct($id) {
        $stmt = $this->db->query("SELECT * FROM products WHERE id = ?", [$id]);
        return $stmt->fetch();
    }
    
    public function getCategories() {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll();
    }
    
    public function createProduct($data, $files) {
        $imagePath = null;
        
        // Загрузка изображения
        if (isset($files['image']) && $files['image']['error'] === UPLOAD_ERR_OK) {
            $imagePath = $this->uploadImage($files['image']);
        }
        
        $productData = [
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'sku' => $data['sku'],
            'stock' => $data['stock'],
            'category_id' => $data['category_id'],
            'image' => $imagePath,
            'status' => $data['status'] ?? 'active'
        ];
        
        return $this->create('products', $productData);
    }
    
    public function updateProduct($id, $data, $files) {
        $productData = [
            'name' => $data['name'],
            'description' => $data['description'],
            'price' => $data['price'],
            'sku' => $data['sku'],
            'stock' => $data['stock'],
            'category_id' => $data['category_id'],
            'status' => $data['status'] ?? 'active'
        ];
        
        // Загрузка нового изображения
        if (isset($files['image']) && $files['image']['error'] === UPLOAD_ERR_OK) {
            $productData['image'] = $this->uploadImage($files['image']);
        }
        
        return $this->update($id, $productData);
    }
    
    public function deleteProduct($id) {
        return $this->delete($id);
    }
    
    private function uploadImage($file) {
        $uploadDir = '../../storage/uploads/';
        $fileName = uniqid() . '_' . $file['name'];
        $filePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return $fileName;
        }
        
        return null;
    }
}
?>