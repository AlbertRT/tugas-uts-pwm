<?php

namespace controllers;

use models\ItemModel;
use models\UserModel;
use models\ClaimModel;
use core\Controller;

class DashboardController extends Controller
{
    private ItemModel  $itemModel;
    private UserModel  $userModel;
    private ClaimModel $claimModel;
    
    public function __construct()
    {
        $this->itemModel  = new ItemModel();
        $this->userModel  = new UserModel();
        $this->claimModel = new ClaimModel();
        $this->requireAdmin();
    }
    
    /**
     * GET /dashboard
     */
    public function showDashboard(): void
    {
        $db = \core\Database::getInstance()->getConnection();
        
        // Stats
        $stats = [];
        
        $stmt = $db->query("SELECT COUNT(*) FROM items WHERE deleted_at IS NULL");
        $stats['total_reports'] = (int) $stmt->fetchColumn();
        
        $stmt = $db->query("SELECT COUNT(*) FROM items WHERE type = 'lost' AND deleted_at IS NULL");
        $stats['lost'] = (int) $stmt->fetchColumn();
        
        $stmt = $db->query("SELECT COUNT(*) FROM items WHERE type = 'found' AND deleted_at IS NULL");
        $stats['found'] = (int) $stmt->fetchColumn();
        
        $stmt = $db->query("SELECT COUNT(*) FROM users");
        $stats['users'] = (int) $stmt->fetchColumn();
        
        $stmt = $db->query("SELECT COUNT(*) FROM claims WHERE status = 'approved' ");
        $stats['claims'] = (int) $stmt->fetchColumn();
        
        
        $stmt = $db->query("SELECT COUNT(*) FROM claims WHERE status = 'pending' AND deleted_at IS NULL");
        $stats['pending_claims'] = (int) $stmt->fetchColumn();
        
        // Laporan terbaru
        $stmt = $db->query(
            "SELECT i.id, i.report_number, i.type, i.title, i.status, i.created_at,
                    c.name AS category_name,
                    u.username AS reporter_name
             FROM items i
             JOIN categories c ON c.id = i.category_id
             LEFT JOIN users u ON u.id = i.user_id
             WHERE i.deleted_at IS NULL
             ORDER BY i.created_at DESC
             LIMIT 5"
        );
        $recentReports = $stmt->fetchAll();
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        
        require __DIR__ . '/../views/dashboard/dashboard.php';
    }
    
    /**
     * GET /dashboard/items/lost
     */
    public function showLostItems(): void
    {
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->query(
            "SELECT i.*, c.name AS category_name,
                    l.name AS location_name,
                    u.username AS reporter_name
             FROM items i
             JOIN categories c ON c.id = i.category_id
             LEFT JOIN locations l ON l.id = i.location_id
             LEFT JOIN users u ON u.id = i.user_id
             WHERE i.type = 'lost' AND i.deleted_at IS NULL
             ORDER BY i.created_at DESC"
        );
        $items = $stmt->fetchAll();
        
        require __DIR__ . '/../views/dashboard/items/lost/lost.php';
    }
    
    /**
     * GET /dashboard/claims
     */
    public function showClaims(): void
    {
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->query(
            "SELECT c.*,
                    i.title        AS item_title,
                    i.report_number,
                    u.username     AS claimer_username
             FROM claims c
             JOIN items i ON i.id = c.item_id
             LEFT JOIN users u ON u.id = c.claimer_id
             WHERE c.deleted_at IS NULL
             ORDER BY c.created_at DESC"
        );
        $claims = $stmt->fetchAll();
        
        require __DIR__ . '/../views/dashboard/items/claims/claims.php';
    }
    
    /**
     * GET /dashboard/users
     */
    public function showUsers(): void
    {
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->query(
            "SELECT u.*,
                    COUNT(i.id) AS total_reports
             FROM users u
             LEFT JOIN items i ON i.user_id = u.id AND i.deleted_at IS NULL
             GROUP BY u.id
             ORDER BY u.created_at DESC"
        );
        $users = $stmt->fetchAll();
        
        require __DIR__ . '/../views/dashboard/users/users.php';
    }
    
    /**
     * POST /dashboard/items/:id/delete
     * Admin force delete laporan
     */
    public function deleteItem(string $itemId): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/dashboard');
        }
        
        $db   = \core\Database::getInstance()->getConnection();
        $stmt = $db->prepare("UPDATE items SET deleted_at = NOW() WHERE id = :id");
        $stmt->execute([':id' => $itemId]);
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Laporan berhasil dihapus.'];
        $this->redirect('/dashboard');
    }
    
    // ----------------------------------------------------------------
    // PRIVATE HELPERS
    // ----------------------------------------------------------------
    
    private function requireAdmin(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (empty($_SESSION['user'])) {
            header('Location: /auth/login');
            exit;
        }
        
        if ($_SESSION['user']['role'] !== 'admin') {
            header('Location: /');
            exit;
        }
    }
}