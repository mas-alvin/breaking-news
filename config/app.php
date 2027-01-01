<?php

declare(strict_types=1);

if (!defined('APP_ROOT')) {
    define('APP_ROOT', dirname(__DIR__));
}

function app_base_url(): string
{
    static $baseUrl = null;
    if ($baseUrl !== null) {
        return $baseUrl;
    }

    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $appRoot = realpath(APP_ROOT);

    if ($docRoot !== false && $appRoot !== false) {
        $docRoot = rtrim(str_replace('\\', '/', $docRoot), '/');
        $appRoot = rtrim(str_replace('\\', '/', $appRoot), '/');

        if ($appRoot === $docRoot) {
            $baseUrl = '';
            return $baseUrl;
        }

        if (str_starts_with($appRoot, $docRoot . '/')) {
            $baseUrl = substr($appRoot, strlen($docRoot));
            return $baseUrl;
        }
    }

    $baseUrl = '';
    return $baseUrl;
}

function url(string $path = ''): string
{
    $base = rtrim(app_base_url(), '/');
    $cleanPath = ltrim($path, '/');

    if ($cleanPath === '') {
        return ($base !== '' ? $base : '') . '/';
    }

    return ($base !== '' ? $base : '') . '/' . $cleanPath;
}

function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
