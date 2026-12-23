<?php
// Router exclusivo para el servidor embebido de PHP (php -S).
// Reproduce la reescritura de public/.htaccess (usada por Apache) para que
// las URLs "bonitas" (ej. /auth/login) lleguen a index.php?url=auth/login.
// No lo usa Apache/.htaccess ni forma parte del patron MVC de la app.

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Si la URL pide un archivo real (css, js, etc.), se sirve tal cual.
if ($uri !== '/' && file_exists(__DIR__ . $uri) && !is_dir(__DIR__ . $uri)) {
    return false;
}

$_GET['url'] = ltrim($uri, '/');
require __DIR__ . '/index.php';
