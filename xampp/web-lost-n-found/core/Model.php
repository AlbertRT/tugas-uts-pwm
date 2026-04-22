<?php

namespace core;
class Model
{
    protected $table;
    protected $query;
    protected string $prefix;
    protected int $randomLength = 11;
    
    public function __construct()
    {
        $pdo = Database::getInstance()->getConnection();
        $this->query = new QueryBuilder($pdo, $this->table);
    }
    
    protected function generateId(): string
    {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $random = '';
        for ($i = 0; $i < $this->randomLength; $i++) {
            $random .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $this->prefix . $random;
    }
    
    public function generateUniqueId(): string
    {
        do {
            $id = $this->generateId();
            $exists = $this->query->where('id', $id)->first();
        } while ($exists);
        
        return $id;
    }
    
    public function findAll()
    {
        return $this->query->get();
    }
    
    public function find($id)
    {
        return $this->query
            ->where('id', $id)
            ->first();
    }
    
    public function findBy($column, $value)
    {
        return $this->query
            ->where($column, $value)
            ->get();
    }
    
    public function create($data)
    {
        if (!empty($this->prefix) && empty($data['id'])) {
            $data['id'] = $this->generateUniqueId();
        }
        return $this->query->insert($data);
    }
    
    public function updateById($id, $data)
    {
        return $this->query
            ->where('id', $id)
            ->update($data);
    }
    
    /**
     * Default delete = Soft Delete
     */
    public function delete($id)
    {
        return $this->query
            ->where('id', $id)
            ->softDelete();
    }
    
    /**
     * Permanent delete
     */
    public function forceDelete($id)
    {
        return $this->query
            ->where('id', $id)
            ->forceDelete();
    }
}