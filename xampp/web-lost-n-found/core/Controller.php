<?php

namespace core;

class Controller 
{
    protected function redirect(string $url): void
    {
        \core\Url::redirect($url);
    }

    protected function setFlash(string $type, string $message): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    protected function redirectWithErrors(string $url, array $errors, array $oldInput = []): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['errors']    = $errors;
        $_SESSION['old_input'] = $oldInput;
        $this->redirect($url);
    }
}