<?php

namespace controllers;

use models\ItemModel;
use models\CategoryModel;
use models\LocationModel;
use models\ClaimModel;
use validators\ReportValidator;
use core\Controller;

class UserController extends Controller
{
    private ItemModel  $itemModel;
    private ClaimModel $claimModel;
    
    public function __construct()
    {
        $this->itemModel  = new ItemModel();
        $this->claimModel = new ClaimModel();
        $this->requireLogin();
    }
    
    /**
     * GET /user/reports
     */
    public function reports(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $user    = $_SESSION['user'];
        $reports = $this->itemModel->findByUserId($user['id']);
        
        // Ambil klaim untuk setiap laporan
        $claimsMap = [];
        foreach ($reports as $r) {
            $claimsMap[$r['id']] = $this->claimModel->findByItemId($r['id']);
        }
        
        require __DIR__ . '/../views/user/reports.php';
    }
    
    /**
     * GET /user/reports/:id/edit
     */
    public function edit(string $itemId): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $user       = $_SESSION['user'];
        $item       = $this->itemModel->findByIdAndUser($itemId, $user['id']);
        $categories = (new CategoryModel())->findAll();
        $locationGroups = (new LocationModel())->getAllGroupedByLine();
        
        if (!$item) {
            $this->setFlash('error', 'Laporan tidak ditemukan.');
            $this->redirect('/user/reports');
            return;
        }
        
        $errors   = $_SESSION['errors']    ?? [];
        $oldInput = $_SESSION['old_input'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old_input']);
        
        require __DIR__ . '/../views/user/edit.php';
    }
    
    /**
     * POST /user/reports/:id/edit
     */
    public function update(string $itemId): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/reports');
        }
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $user = $_SESSION['user'];
        $item = $this->itemModel->findByIdAndUser($itemId, $user['id']);
        
        if (!$item) {
            $this->setFlash('error', 'Laporan tidak ditemukan.');
            $this->redirect('/user/reports');
            return;
        }
        
        $validator = new ReportValidator();
        if (!$validator->validate($_POST)) {
            $this->redirectWithErrors("/user/reports/{$itemId}/edit", $validator->getErrors(), $_POST);
            return;
        }
        
        $this->itemModel->updateById($itemId, [
            'category_id'   => $_POST['category_id'],
            'location_id'   => $_POST['location_id'],
            'type'          => $_POST['type'],
            'title'         => trim($_POST['title']),
            'description'   => trim($_POST['description']),
            'found_time'    => $_POST['incident_date'],
        ]);
        
        $this->setFlash('success', 'Laporan berhasil diperbarui!');
        $this->redirect('/user/reports');
    }
    
    /**
     * POST /user/reports/:id/delete
     */
    public function delete(string $itemId): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/reports');
        }
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $user = $_SESSION['user'];
        $item = $this->itemModel->findByIdAndUser($itemId, $user['id']);
        
        if (!$item) {
            $this->setFlash('error', 'Laporan tidak ditemukan.');
            $this->redirect('/user/reports');
            return;
        }
        
        $this->itemModel->delete($itemId);
        $this->setFlash('success', 'Laporan berhasil dihapus.');
        $this->redirect('/user/reports');
    }
    
    
    /**
     * POST /user/reports/:id/close
     * Pemilik tandai laporan sebagai closed
     */
    public function close(string $itemId): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/reports');
        }
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $user = $_SESSION['user'];
        $item = $this->itemModel->findByIdAndUser($itemId, $user['id']);
        
        if (!$item) {
            $this->setFlash('error', 'Laporan tidak ditemukan.');
            $this->redirect('/user/profile');
            return;
        }
        
        $this->itemModel->updateById($itemId, ['status' => 'closed']);
        $this->setFlash('success', 'Laporan berhasil ditandai sebagai selesai.');
        $this->redirect('/user/profile');
    }
    
    /**
     * GET /user/profile
     */
    public function profile(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $user    = $_SESSION['user'];
        $reports = $this->itemModel->findByUserId($user['id']);
        
        // Hitung ringkasan
        $summary = [
            'total'   => count($reports),
            'open'    => count(array_filter($reports, fn($r) => $r['status'] === 'open')),
            'claimed' => count(array_filter($reports, fn($r) => $r['status'] === 'claimed')),
            'closed'  => count(array_filter($reports, fn($r) => $r['status'] === 'closed')),
        ];
        
        // Klaim masuk untuk semua laporan
        $totalClaims = 0;
        foreach ($reports as $r) {
            $totalClaims += count($this->claimModel->findByItemId($r['id']));
        }
        
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        
        require __DIR__ . '/../views/user/profile.php';
    }
    
    // ----------------------------------------------------------------
    // PRIVATE HELPERS
    // ----------------------------------------------------------------
    
    private function requireLogin(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['user'])) {
            header('Location: /auth/login');
            exit;
        }
    }
    
    private function setFlash(string $type, string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
    
    private function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
    
    private function redirectWithErrors(string $url, array $errors, array $oldInput = []): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['errors']    = $errors;
        $_SESSION['old_input'] = $oldInput;
        $this->redirect($url);
    }
}

