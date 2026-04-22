<?php

namespace core;

class Controller
{
    /**
     * Set flash message ke session
     */
    
    protected function setFlash(string $type, string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
    
    /**
     * Redirect ke URL
     */
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
    
    /**
     * Redirect dengan errors + old input di session
     */
    protected function redirectWithErrors(string $url, array $errors, array $oldInput = []): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['errors']    = $errors;
        $_SESSION['old_input'] = $oldInput;
        $this->redirect($url);
    }
}