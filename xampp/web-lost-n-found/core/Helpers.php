<?php

/**
 * Helper global functions
 * require_once di public/index.php sebelum router
 */

/**
 * Generate URL yang otomatis deteksi mod_rewrite
 *
 * Pemakaian di view:
 *   <a href="<?= url('/auth/login') ?>">Login</a>
 *   <form action="<?= url('/report/create') ?>" method="POST">
 */
function url(string $path): string
{
    return \core\Url::to($path);
}

/**
 * Redirect ke path
 */
function redirect(string $path): void
{
    \core\Url::redirect($path);
}   