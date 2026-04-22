<?php

namespace core;

class Url
{
    private static ?bool $rewriteActive = null;

    /**
     * Cek apakah mod_rewrite aktif
     */
    public static function isRewriteActive(): bool
    {
        if (self::$rewriteActive !== null) {
            return self::$rewriteActive;
        }

        self::$rewriteActive = (
            function_exists('apache_get_modules') &&
            in_array('mod_rewrite', apache_get_modules())
        );

        return self::$rewriteActive;
    }

    /**
     * Generate URL yang sesuai dengan mode routing
     *
     * Contoh:
     *   Url::to('/auth/login')
     *   → mod_rewrite aktif  : /web-lost-n-found/auth/login
     *   → mod_rewrite nonaktif: /web-lost-n-found/public/index.php?url=auth/login
     */
    public static function to(string $path): string
    {
        $basePath = defined('BASE_PATH') ? BASE_PATH : '';
        $path     = '/' . ltrim($path, '/');

        if (self::isRewriteActive()) {
            return $basePath . $path;
        }

        return $basePath . '/public/index.php?url=' . ltrim($path, '/');
    }

    /**
     * Redirect ke URL
     */
    public static function redirect(string $path): void
    {
        header('Location: ' . self::to($path));
        exit;
    }
}   