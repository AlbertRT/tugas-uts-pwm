<?php

namespace models;

use core\Model;

class UserModel extends Model
{
    protected $table        = 'users';
    protected string $prefix       = 'USRID';
    
    /**
     * Cari user berdasarkan email
     */
    public function findByEmail(string $email): array|null
    {
        return $this->query
            ->where('email', $email)
            ->first();
    }
}