<?php

namespace core;
use PDO;
class Database
{
    private static $instance = null;
    private $connection;
    
    private function __construct()
    {
        $config = require __DIR__ . '/../config/config.php';
        
        $host = $config['db_host'];
        $port = $config['db_port'];
        $dbname = $config['db_name'];
        $username = $config['db_user'];
        $password = $config['db_pass'];
        
        try {
            
            // Base PDO options
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];
            
            // Jika SSL diaktifkan, tambahkan konfigurasi SSL
            if (!empty($config['db_ssl']) && $config['db_ssl'] === true) {
                
                // Pastikan file SSL ada
                if (!file_exists($config['db_ssl_ca'])) {
                    die("File SSL tidak ditemukan: " . $config['db_ssl_ca']);
                }
                
                if (defined('\Pdo\Mysql::ATTR_SSL_CA')) {
                    $options[\Pdo\Mysql::ATTR_SSL_CA] = $config['db_ssl_ca'];
                    $options[\Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT] = true;
                } else {
                    $options[PDO::MYSQL_ATTR_SSL_CA] = $config['db_ssl_ca'];
                    $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
                }
            }
            
            $this->connection = new PDO(
                "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
                $username,
                $password,
                $options
            );
            
        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        
        return self::$instance;
    }
    
    public function getConnection()
    {
        return $this->connection;
    }
}