<?php

namespace controllers;

use models\ItemModel;
use models\CategoryModel;
use models\LocationModel;
use models\ReporterContactModel;
use validators\ReportValidator;
use validators\ReporterContactValidator;
use core\Controller;

class ReportController extends Controller
{
    private ItemModel            $itemModel;
    private CategoryModel        $categoryModel;
    private LocationModel        $locationModel;
    private ReporterContactModel $contactModel;
    
    public function __construct()
    {
        $this->itemModel     = new ItemModel();
        $this->categoryModel = new CategoryModel();
        $this->locationModel = new LocationModel();
        $this->contactModel  = new ReporterContactModel();
    }
    
    /**
     * GET /report/create
     */
    public function create(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $categories     = $this->categoryModel->findAll();
        $locationGroups = $this->locationModel->getAllGroupedByLine();
        $errors         = $_SESSION['errors']    ?? [];
        $oldInput       = $_SESSION['old_input'] ?? [];
        unset($_SESSION['errors'], $_SESSION['old_input']);
        require __DIR__ . '/../views/report/create.php';
    }
    
    /**
     * POST /report/create
     */
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/report/create');
        }
        
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $isGuest = empty($_SESSION['user']);
        
        // --- Validasi laporan ---
        $reportValidator = new ReportValidator();
        if (!$reportValidator->validate($_POST)) {
            $this->redirectWithErrors('/report/create', $reportValidator->getErrors(), $_POST);
            return;
        }
        
        // --- Validasi kontak (hanya guest) ---
        if ($isGuest) {
            $contactValidator = new ReporterContactValidator();
            if (!$contactValidator->validate($_POST)) {
                $this->redirectWithErrors('/report/create', $contactValidator->getErrors(), $_POST);
                return;
            }
        }
        
        // --- Validasi foto ---
        $uploadedFile = null;
        if (!empty($_FILES['photo']['name']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $check = $this->validatePhoto($_FILES['photo']);
            if ($check !== true) {
                $this->redirectWithErrors('/report/create', [$check], $_POST);
                return;
            }
            $uploadedFile = $_FILES['photo'];
        }
        
        // --- Transaction ---
        $db = \core\Database::getInstance()->getConnection();
        $db->beginTransaction();
        
        try {
            $itemId       = $this->itemModel->generateUniqueId();
            $reportNumber = $this->itemModel->generateReportNumber();
            $userId       = $_SESSION['user']['id'] ?? null;
            
            // Insert item
            $this->itemModel->create([
                'id'            => $itemId,
                'report_number' => $reportNumber,
                'user_id'       => $userId,
                'category_id'   => $_POST['category_id'],
                'location_id'   => $_POST['location_id'],
                'type'          => $_POST['type'],
                'title'         => trim($_POST['title']),
                'description'   => trim($_POST['description']),
                'incident_date'    => $_POST['incident_date'],
                'status'        => 'open',
            ]);
            
            // Insert kontak pelapor (hanya guest)
            if ($isGuest) {
                $this->contactModel->create([
                    'item_id' => $itemId,
                    'name'    => trim($_POST['contact_name']),
                    'email'   => trim($_POST['contact_email']) ?: null,
                    'phone'   => trim($_POST['contact_phone']) ?: null,
                ]);
            }
            
            // Upload & insert foto
            if ($uploadedFile) {
                $imagePath  = $this->uploadPhoto($uploadedFile);
                if ($imagePath === false) {
                    throw new \RuntimeException('Gagal mengupload foto.');
                }
                $imageModel = new \models\ItemImageModel();
                $imageModel->create([
                    'item_id'    => $itemId,
                    'file_path'  => $imagePath,
                    'is_primary' => 1,
                ]);
            }
            
            $db->commit();
            $this->redirect('/report/' . $reportNumber);
            
        } catch (\Exception $e) {
            $db->rollBack();
            if (!empty($imagePath) && file_exists(__DIR__ . '/../public' . $imagePath)) {
                unlink(__DIR__ . '/../public' . $imagePath);
            }
            error_log('store() failed: ' . $e->getMessage());
            $this->redirectWithErrors('/report/create', [
                'Terjadi kesalahan saat menyimpan laporan. Silakan coba lagi.'
            ], $_POST);
        }
    }
    
    /**
     * GET /report/search?q=RPT-xxx
     */
    public function search(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $q = strtoupper(trim($_GET['q'] ?? ''));
        
        if (!empty($q)) {
            $item = $this->itemModel->findByReportNumber($q);
            if (!$item) $notFound = true;
        }
        
        require __DIR__ . '/../views/report/show.php';
    }
    
    /**
     * GET /report/:reportNumber
     */
    public function show(string $reportNumber): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        $item = $this->itemModel->findByReportNumber($reportNumber);
        
        if (!$item) {
            $notFound = true;
            require __DIR__ . '/../views/report/show.php';
            return;
        }
        
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        
        require __DIR__ . '/../views/report/show.php';
    }
    
    
    
    // ----------------------------------------------------------------
    // PRIVATE HELPERS
    // ----------------------------------------------------------------
    
    private function validatePhoto(array $file): string|true
    {
        $allowed = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize = 3 * 1024 * 1024;
        if (!in_array($file['type'], $allowed, true)) return 'Format foto tidak valid. Gunakan JPG, PNG, atau WEBP.';
        if ($file['size'] > $maxSize) return 'Ukuran foto maksimal 3MB.';
        return true;
    }
    
    private function uploadPhoto(array $file): string|false
    {
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = bin2hex(random_bytes(12)) . '.' . $ext;
        $dir      = __DIR__ . '/../public/uploads/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $dest = $dir . $filename;
        if (!move_uploaded_file($file['tmp_name'], $dest)) return false;
        return '/uploads/' . $filename;
    }
}