<?php

namespace controllers;

use models\UserModel;
use validators\RegisterValidator;
use validators\LoginValidator;
use core\Controller;

class AuthController extends Controller
{
    private UserModel $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
    }
    
    // REGISTER
    
    /**
     * TAMPILKAN FORM REGISTER
     * GET /register
     *
     */
    
    public function showRegister(): void
    {
        require __DIR__ . '/../views/auth/register.php';
    }
    
    /**
     * PROSES FORM REGISTER
     * POST /register
     *
     */
    
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST')
        {
            $this->redirect('/auth/register');
        }
        
        $username = $_POST['username'] ?? "";
        $email = trim($_POST['email'] ?? "");
        $phone = trim($_POST['phone'] ?? "");
        $password = $_POST['password'] ?? "";
        $confirm = $_POST['confirm'] ?? "";
        
        $validator = new RegisterValidator();
        if (!$validator->validate($_POST)) {
            $this->redirectWithErrors('/auth/register', $validator->getErrors(), [
                'username' => trim($_POST['username'] ?? ''),
                'email'    => trim($_POST['email']    ?? ''),
                'phone'    => trim($_POST['phone']    ?? ''),
            ]);
            return;
        }
        
        // -- Cek Duplikat User
        $existing = $this->userModel->findByEmail($email);
        
        if ($existing) {
            $this->redirectWithErrors('/auth/register', ['Email sudah terdaftar'], [
                'email' => $email,
                'phone' => $phone,
            ]);
        }
        
        // -- Simpan User Baru
        $result = $this->userModel->create([
            'username' => $username,
            'email' => $email,
            'phone' => $phone,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
            'role' => 'user'
        ]);
        
        error_log("=== LOG: " . json_encode($result));
        
        $this->setFlash('success', 'Registrasi berhasil! Silakan login.');
        $this->redirect('/auth/login');
    }
    
    // LOGIN
    
    public function showLogin(): void
    {
        require __DIR__ . '/../views/auth/login.php';
    }
    
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/auth/login');
        }
        
        $validator = new LoginValidator();
        
        if (!$validator->validate($_POST)) {
            $this->redirectWithErrors('/auth/login', $validator->getErrors(), [
                'email' => trim($_POST['email'] ?? ''),
            ]);
            return;
        }
        
        $user = $this->userModel->findByEmail(trim($_POST['email']));
        
        if (!$user || !password_verify($_POST['password'], $user['password_hash'])) {
            $this->redirectWithErrors('/auth/login', ['Email atau password salah.'], [
                'email' => trim($_POST['email'] ?? ''),
            ]);
            return;
        }
        
        // Simpan session
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['user'] = [
            'id'       => $user['id'],
            'username' => $user['username'],
            'email'    => $user['email'],
            'role'     => $user['role'],
        ];
        
        $this->setFlash('success', 'Selamat datang, ' . $user['username'] . '!');
        $this->redirect('/');
    }
    
    // LOGOUT
    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        $this->redirect('/auth/login');
    }
}