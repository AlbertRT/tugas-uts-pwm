<?php

namespace models;

use core\Model;

class LocationModel extends Model
{
    protected $table            = 'locations';
    protected string $prefix    = 'LOCID';
    protected int $randomLength = 11;
    
    /**
     * Ambil semua stasiun dikelompokkan per line
     * Return: ['Cikarang Line' => [...], 'Bogor Line' => [...], ...]
     */
    public function getAllGroupedByLine(): array
    {
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->prepare(
            "SELECT id, name, line
             FROM locations
             WHERE deleted_at IS NULL
             ORDER BY line ASC, name ASC"
        );
        $stmt->execute();
        $rows = $stmt->fetchAll();
        
        // Stasiun multi-line masuk ke semua group line-nya
        $grouped = [];
        foreach ($rows as $row) {
            $lines = array_map('trim', explode(',', $row['line']));
            foreach ($lines as $line) {
                $grouped[$line][] = $row;
            }
        }
        
        ksort($grouped);
        return $grouped;
    }
    
    /**
     * Cari satu stasiun berdasarkan ID
     */
    public function findById(string $id): array|false
    {
        return $this->query->where('id', $id)->first();
    }
}