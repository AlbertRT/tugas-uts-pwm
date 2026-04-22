<?php

namespace models;

use core\Model;

class ReporterContactModel extends Model
{
    protected $table            = 'reporter_contacts';
    protected string $prefix    = 'RCID';
    protected int $randomLength = 12; // 4 + 12 = 16 karakter
    
    public function findByItemId(string $itemId): array|false
    {
        return $this->query
            ->where('item_id', $itemId)
            ->first();
    }
}