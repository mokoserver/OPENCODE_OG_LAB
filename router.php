<?php
/**
 * Роутер для локальной разработки с красивыми URL:
 *   php -S localhost:8123 -t site router.php
 *
 * /about/ -> about.php, /blog/ -> blog.php и т.д.
 * Статические ассеты отдаются как есть.
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = '/' . trim($path, '/');
if ($path !== '/') {
    $path .= '/';
}

$routes = [
    '/' => 'index.php',
    '/about/' => 'about.php',
    '/blog/' => 'blog.php',
    '/video/' => 'video.php',
    '/contacts/' => 'contacts.php',
    '/brandbook/' => 'brandbook.php',
    '/projects/' => 'projects.php',
];

if (isset($routes[$path])) {
    require __DIR__ . '/site/' . $routes[$path];
    return true;
}

// Ассеты и прочее — встроенный сервер отдаст сам.
return false;
