<?php

namespace controllers;

use models\ItemModel;
use models\ClaimModel;
use validators\ClaimValidator;
use core\Controller;

class ClaimController extends Controller
{
    private ItemModel  $itemModel;
    private ClaimModel $claimModel;
    
    public function __construct()
    {
        $this->itemModel  = new ItemModel();
        $this->claimModel = new ClaimModel();
    }
    
    /**
     * GET /claim/:reportNumber
     * Form klaim
     */
    public function create(string $reportNumber): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $item = $this->itemModel->findByReportNumber($reportNumber);
        
        // Laporan tidak ada
        if (!$item) {
            $this->setFlash('error', 'Laporan tidak ditemukan.');
            $this->redirect('/');
            return;
        }
        
        // Hanya laporan lost & open yang bisa diklaim
        if ($item['type'] !== 'lost' || $item['status'] !== 'open') {
            $this->setFlash('error', 'Laporan ini tidak bisa diklaim.');
            $this->redirect('/report/' . $reportNumber);
            return;
        }
        
        // Pemilik laporan tidak bisa klaim miliknya sendiri
        $userId = $_SESSION['user']['id'] ?? null;
        if ($userId && $userId === $item['user_id']) {
            $this->setFlash('error', 'Kamu tidak bisa mengklaim laporan milikmu sendiri.');
            $this->redirect('/report/' . $reportNumber);
            return;
        }
        
        $errors   = $_SESSION['errors']    ?? [];
        $oldInput = $_SESSION['old_input'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old_input']);
        
        require __DIR__ . '/../views/claim/create.php';
    }
    
    /**
     * POST /claim/:reportNumber
     * Proses submit klaim
     */
    public function store(string $reportNumber): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/claim/' . $reportNumber);
        }
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $item = $this->itemModel->findByReportNumber($reportNumber);
        
        if (!$item || $item['type'] !== 'lost' || $item['status'] !== 'open') {
            $this->setFlash('error', 'Laporan tidak ditemukan atau tidak bisa diklaim.');
            $this->redirect('/');
            return;
        }
        
        $userId     = $_SESSION['user']['id'] ?? null;
        $isLoggedIn = !empty($userId);
        
        // Inject flag login ke POST biar validator bisa cek
        $_POST['_is_logged_in'] = $isLoggedIn ? '1' : '';
        
        $validator = new ClaimValidator();
        if (!$validator->validate($_POST)) {
            $this->redirectWithErrors('/claim/' . $reportNumber, $validator->getErrors(), $_POST);
            return;
        }
        
        // Validasi foto bukti
        $imagePath = null;
        if (!empty($_FILES['proof_image']['name']) && $_FILES['proof_image']['error'] === UPLOAD_ERR_OK) {
            $check = $this->validatePhoto($_FILES['proof_image']);
            if ($check !== true) {
                $this->redirectWithErrors('/claim/' . $reportNumber, [$check], $_POST);
                return;
            }
            $imagePath = $this->uploadPhoto($_FILES['proof_image']);
            if ($imagePath === false) {
                $this->redirectWithErrors('/claim/' . $reportNumber, ['Gagal mengupload foto bukti.'], $_POST);
                return;
            }
        }
        
        $db = \core\Database::getInstance()->getConnection();
        $db->beginTransaction();
        
        try {
            // Insert klaim
            $claimId = $this->claimModel->generateUniqueId();
            $this->claimModel->create([
                'id'                => $claimId,
                'item_id'           => $item['id'],
                'claimer_id'        => $userId,
                'claimer_name'      => $isLoggedIn ? null : trim($_POST['claimer_name']),
                'claimer_email'     => $isLoggedIn ? null : (trim($_POST['claimer_email']) ?: null),
                'claimer_phone'     => $isLoggedIn ? null : (trim($_POST['claimer_phone']) ?: null),
                'proof_description' => trim($_POST['proof_description']),
                'proof_image'       => $imagePath,
                'status'            => 'pending',
            ]);
            
            // Update status item jadi 'claimed'
            $this->itemModel->updateById($item['id'], ['status' => 'claimed']);
            
            $db->commit();
            
            $this->setFlash('success', 'Klaim berhasil dikirim! Tunggu konfirmasi dari pemilik laporan.');
            $this->redirect('/report/' . $reportNumber);
            
        } catch (\Exception $e) {
            $db->rollBack();
            
            if ($imagePath && file_exists(__DIR__ . '/../public' . $imagePath)) {
                unlink(__DIR__ . '/../public' . $imagePath);
            }
            
            error_log('ClaimController::store() failed: ' . $e->getMessage());
            $this->redirectWithErrors('/claim/' . $reportNumber, [
                'Terjadi kesalahan. Silakan coba lagi.'
            ], $_POST);
        }
    }
    
    /**
     * POST /claim/:claimId/approve
     * Pemilik laporan approve klaim
     */
    public function approve(string $claimId): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/reports');
        }
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user']['id'] ?? null;
        
        if (!$userId) {
            $this->redirect('/auth/login');
            return;
        }
        
        $claim = $this->claimModel->findByIdWithItem($claimId);
        
        if (!$claim || $claim['item_owner_id'] !== $userId) {
            $this->setFlash('error', 'Klaim tidak ditemukan.');
            $this->redirect('/user/reports');
            return;
        }
        
        $db = \core\Database::getInstance()->getConnection();
        $db->beginTransaction();
        
        try {
            $this->claimModel->updateStatus($claimId, 'approved', $_POST['note'] ?? '');
            $this->itemModel->updateById($claim['item_id'], ['status' => 'closed']);
            
            error_log('=== ITEM ID: ' . $claim['item_id']);
            error_log('=== UPDATE RESULT: ' . json_encode(
                    $this->itemModel->updateById($claim['item_id'], ['status' => 'closed'])
                ));
            
            $db->commit();
            
            $this->setFlash('success', 'Klaim disetujui. Laporan ditutup.');
        } catch (\Exception $e) {
            $db->rollBack();
            error_log('approve() failed: ' . $e->getMessage());
            $this->setFlash('error', 'Gagal menyetujui klaim.');
        }
        
        $this->redirect('/user/reports');
    }
    
    /**
     * POST /claim/:claimId/reject
     * Pemilik laporan reject klaim
     */
    public function reject(string $claimId): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/user/reports');
        }
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        $userId = $_SESSION['user']['id'] ?? null;
        
        if (!$userId) {
            $this->redirect('/auth/login');
            return;
        }
        
        $claim = $this->claimModel->findByIdWithItem($claimId);
        
        if (!$claim || $claim['item_owner_id'] !== $userId) {
            $this->setFlash('error', 'Klaim tidak ditemukan.');
            $this->redirect('/user/reports');
            return;
        }
        
        $db = \core\Database::getInstance()->getConnection();
        $db->beginTransaction();
        
        try {
            $this->claimModel->updateStatus($claimId, 'rejected', $_POST['note'] ?? '');
            // Kembalikan status item ke open
            $this->itemModel->updateById($claim['item_id'], ['status' => 'open']);
            $db->commit();
            
            $this->setFlash('success', 'Klaim ditolak. Laporan kembali terbuka.');
        } catch (\Exception $e) {
            $db->rollBack();
            error_log('reject() failed: ' . $e->getMessage());
            $this->setFlash('error', 'Gagal menolak klaim.');
        }
        
        $this->redirect('/user/reports');
    }
    
    // ----------------------------------------------------------------
    // PRIVATE HELPERS
    // ----------------------------------------------------------------
    
    private function validatePhoto(array $file): string|bool
    {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = 3 * 1024 * 1024;
        if (!in_array($file['type'], $allowed, true)) return 'Format foto tidak valid. Gunakan JPG, PNG, atau WEBP.';
        if ($file['size'] > $maxSize) return 'Ukuran foto bukti maksimal 3MB.';
        return true;
    }
    
    private function uploadPhoto(array $file): string|bool
    {
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = bin2hex(random_bytes(12)) . '.' . $ext;
        $dir      = __DIR__ . '/../public/uploads/claim/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $dest = $dir . $filename;
        if (!move_uploaded_file($file['tmp_name'], $dest)) return false;
        return '/uploads/claim/' . $filename;
    }
}