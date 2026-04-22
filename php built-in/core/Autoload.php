<?php

/**
 * Autoload Class
 *
 * Memuat class otomatis berdasarkan namespace.
 */

spl_autoload_register(function ($class) {
    
    $basePath = dirname(__DIR__);
    
    // ubah namespace jadi path
    $classPath = str_replace('\\', '/', $class);
    
    $file = $basePath . '/' . $classPath . '.php';
    
    if (file_exists($file)) {
        require_once $file;
    }
});