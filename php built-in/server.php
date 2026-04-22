<?php

// server.php — router script untuk PHP built-in server
// Jalankan dengan: php -S localhost:8080 server.php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

$publicFile = __DIR__ . '/public' . $uri;

// Kalau file statis beneran ada, serve manual
if ($uri !== '/' && file_exists($publicFile) && !is_dir($publicFile)) {
    $ext      = strtolower(pathinfo($publicFile, PATHINFO_EXTENSION));
    $mimeTypes = [
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'webp' => 'image/webp',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'css'  => 'text/css',
        'js'   => 'application/javascript',
        'ico'  => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
    ];
    
    $mime = $mimeTypes[$ext] ?? 'application/octet-stream';
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($publicFile));
    readfile($publicFile);
    exit;
}

// Semua request lainnya → front controller
require_once __DIR__ . '/public/index.php';