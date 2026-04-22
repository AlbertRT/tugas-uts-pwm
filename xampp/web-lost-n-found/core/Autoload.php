<?php

/**
 * Autoload Class
 *
 * Memuat class otomatis berdasarkan namespace.
 */

spl_autoload_register(function ($class) {
    $basePath  = dirname(__DIR__);
    $classPath = str_replace('\\', '/', $class);
    $file      = $basePath . '/' . $classPath . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

require_once __DIR__ . '/helpers.php';
error_log('helpers loaded: ' . function_exists('url') ? 'yes' : 'no');