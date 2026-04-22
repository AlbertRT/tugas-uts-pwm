<?php

namespace core;
use PDO;
class QueryBuilder
{
    protected $pdo;
    protected $table;
    protected $where = [];
    protected $bindings = [];
    
    public function __construct($pdo, $table)
    {
        $this->pdo = $pdo;
        $this->table = $table;
    }
    
    protected function reset()
    {
        $this->where = [];
        $this->bindings = [];
    }
    
    protected function applySoftDeleteFilter()
    {
        $this->where[] = "deleted_at IS NULL";
    }
    
    public function where($column, $value)
    {
        $this->where[] = "{$column} = ?";
        $this->bindings[] = $value;
        return $this;
    }
    
    public function get()
    {
        $this->applySoftDeleteFilter();
        
        $sql = "SELECT * FROM {$this->table}";
        
        if (!empty($this->where)) {
            $sql .= " WHERE " . implode(" AND ", $this->where);
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->bindings);
        
        $this->reset();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function first()
    {
        $data = $this->get();
        return $data[0] ?? null;
    }
    
    public function insert($data)
    {
        error_log('=== INSERT DATA: ' . json_encode($data));
        $columns = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), "?"));
        
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(array_values($data));
        
        return $this->pdo->lastInsertId();
    }
    
    public function update($data)
    {
        $set = [];
        
        foreach ($data as $column => $value) {
            $set[] = "{$column} = ?";
            $this->bindings[] = $value;
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(", ", $set);
        
        if (!empty($this->where)) {
            $sql .= " WHERE " . implode(" AND ", $this->where);
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->bindings);
        
        $this->reset();
        
        return $stmt->rowCount();
    }
    
    /**
     * Soft Delete (default delete)
     */
    public function softDelete()
    {
        $sql = "UPDATE {$this->table} SET deleted_at = NOW()";
        
        if (!empty($this->where)) {
            $sql .= " WHERE " . implode(" AND ", $this->where);
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->bindings);
        
        $this->reset();
        
        return $stmt->rowCount();
    }
    
    /**
     * Hard Delete (hapus permanen)
     */
    public function forceDelete()
    {
        $sql = "DELETE FROM {$this->table}";
        
        if (!empty($this->where)) {
            $sql .= " WHERE " . implode(" AND ", $this->where);
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->bindings);
        
        $this->reset();
        
        return $stmt->rowCount();
    }
}