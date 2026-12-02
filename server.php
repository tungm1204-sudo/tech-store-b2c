<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 *
 * @package  Laravel
 * @author   Taylor Otwell <taylor@laravel.com>
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

$publicDir = realpath(__DIR__ . '/public');
$requestedPath = $uri !== '/' ? realpath($publicDir . $uri) : false;

if (
    $requestedPath !== false
    && $publicDir !== false
    && str_starts_with($requestedPath, $publicDir . DIRECTORY_SEPARATOR)
    && is_file($requestedPath)
) {
    $mimeMap = [
        'css'   => 'text/css; charset=UTF-8',
        'js'    => 'application/javascript; charset=UTF-8',
        'json'  => 'application/json; charset=UTF-8',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'png'   => 'image/png',
        'webp'  => 'image/webp',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'ico'   => 'image/x-icon',
        'woff2' => 'font/woff2',
        'woff'  => 'font/woff',
        'ttf'   => 'font/ttf',
        'mp4'   => 'video/mp4',
        'webm'  => 'video/webm',
    ];
    $ext = strtolower(pathinfo($requestedPath, PATHINFO_EXTENSION));
    if (function_exists('header_remove')) {
        @header_remove('X-Powered-By');
    }
    header('Content-Type: ' . ($mimeMap[$ext] ?? 'application/octet-stream'));
    header('X-Content-Type-Options: nosniff');
    header('Cross-Origin-Resource-Policy: same-origin');
    header('Cache-Control: public, max-age=86400');
    readfile($requestedPath);
    return true;
}

require_once __DIR__ . '/public/index.php';
