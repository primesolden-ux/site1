<?php
class Model {
    protected $db;
    protected $table;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    public function find($id) {
        $stmt = $this->db->query("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
        return $stmt->fetch();
    }
    
    public function all() {
        $stmt = $this->db->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }
    
    public function create($data) {
        // Проверяем что $data - массив
        if (!is_array($data) || empty($data)) {
            throw new Exception("Data must be a non-empty array");
        }
        
        $fields = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        
        $sql = "INSERT INTO {$this->table} ({$fields}) VALUES ({$placeholders})";
        $this->db->query($sql, $data);
        
        return $this->db->getConnection()->lastInsertId();
    }
    
    public function update($id, $data) {
        if (!is_array($data) || empty($data)) {
            throw new Exception("Data must be a non-empty array");
        }
        
        $set = [];
        foreach ($data as $key => $value) {
            $set[] = "{$key} = :{$key}";
        }
        $set = implode(', ', $set);
        
        $data['id'] = $id;
        $sql = "UPDATE {$this->table} SET {$set} WHERE id = :id";
        return $this->db->query($sql, $data);
    }
    
    public function delete($id) {
        return $this->db->query("DELETE FROM {$this->table} WHERE id = ?", [$id]);
    }
}
?>