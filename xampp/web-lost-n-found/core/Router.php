<?php

namespace core;

class Router
{
    private array $routes = [];
    private string $basePath;
    
    /**
     * $basePath = subfolder tempat app jalan
     * misal: '/lost-claims'
     */
    public function __construct(string $basePath = '')
    {
        $this->basePath = rtrim($basePath, '/');
    }
    
    // ── Registrasi route ─────────────────────────────────
    
    public function get(string $path, array $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }
    
    public function post(string $path, array $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }
    
    private function addRoute(string $method, string $path, array $handler): void
    {
        // Ubah :param jadi regex capture group
        // contoh: /item/:id  →  /item/([^/]+)
        $pattern = preg_replace('/:[a-zA-Z_]+/', '([^/]+)', $path);
        $pattern = '@^' . $pattern . '$@';
        
        $this->routes[] = [
            'method'  => $method,
            'pattern' => $pattern,
            'handler' => $handler, // [ClassName::class, 'methodName']
        ];
    }
    
    // ── Jalankan router ──────────────────────────────────
    
    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Ambil URI bersih tanpa basePath dan query string
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = '/' . trim(substr($uri, strlen($this->basePath)), '/');
        
        error_log("=== ROUTER URI: " . $uri);
        error_log("=== METHOD: " . $method);
        
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            
            if (preg_match($route['pattern'], $uri, $matches)) {
                // $matches[0] = full match, sisanya = param
                $params = array_slice($matches, 1);
                
                [$class, $method] = $route['handler'];
                $controller = new $class();
                $controller->$method(...$params);
                return;
            }
        }
        
        // Tidak ada route yang cocok → 404
        $this->notFound();
    }
    
    private function notFound(): void
    {
        http_response_code(404);
        // Kalau ada view 404, load di sini
        if (file_exists(__DIR__ . '/../views/404.php')) {
            require __DIR__ . '/../views/404.php';
        } else {
            echo '<h1>404 — Halaman tidak ditemukan</h1>';
        }
    }
}