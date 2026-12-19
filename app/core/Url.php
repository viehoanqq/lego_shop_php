<?php
function app_base_path() {
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $basePath = str_replace('\\', '/', dirname($scriptName));

    return ($basePath === '.' || $basePath === '/') ? '' : rtrim($basePath, '/');
}

function app_url($path = '') {
    return app_base_path() . '/' . ltrim((string)$path, '/');
}

function app_current_path() {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? app_url(''), PHP_URL_PATH);

    return is_string($path) && $path !== '' ? $path : app_url('');
}
