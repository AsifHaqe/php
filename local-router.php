<?php

$publicPath = __DIR__ . '/public';

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'
);

// Preserve the original static admin dashboard.
if ($uri === '/admin' || $uri === '/admin/') {
    readfile($publicPath . '/admin/index.html');
    return true;
}

// Serve actual files, but do not mistake directories for files.
if ($uri !== '/' && is_file($publicPath . $uri)) {
    return false;
}

// Forward all other requests to Laravel.
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $publicPath . '/index.php';
$_SERVER['DOCUMENT_ROOT'] = $publicPath;

require $publicPath . '/index.php';
