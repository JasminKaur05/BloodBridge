<?php
$uri = urldecode($_SERVER['REQUEST_URI']);
$path = parse_url($uri, PHP_URL_PATH);

// Serve API requests
if (preg_match('#^/php/(.+\.php)$#', $path, $matches)) {
    $file = __DIR__ . '/php/' . $matches[1];
    if (file_exists($file)) {
        require $file;
        return;
    }
}

// Serve index.html at root
if ($path === '/' || $path === '') {
    readfile(__DIR__ . '/index.html');
    return;
}

// Serve static files (let PHP built-in server handle them)
$file = __DIR__ . $path;
if (file_exists($file) && is_file($file)) {
    return false;
}

// Fallback to index.html for SPA-like routing
readfile(__DIR__ . '/index.html');
