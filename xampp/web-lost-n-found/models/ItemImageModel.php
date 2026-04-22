<?php

namespace models;

use core\Model;

class ItemImageModel extends Model
{
    protected $table          = 'item_images';
    protected string $prefix  = 'IMGID';
    protected int $randomLength = 11; // 5 + 11 = 16 karakter
}