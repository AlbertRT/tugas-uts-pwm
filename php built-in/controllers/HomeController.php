<?php

namespace controllers;

use models\ItemModel;
class HomeController
{
    public function index(): void
    {
        $itemModel   = new ItemModel();
        $recentItems = $itemModel->getRecent(6);
        
        require __DIR__ . '/../views/index.php';
    }
}