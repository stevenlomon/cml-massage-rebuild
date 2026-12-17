<?php
declare(strict_types=1);

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/' || $uri === '/index.php') {
    require __DIR__ . '/home.php';
    return true;
}

if (preg_match('#^/wp-|^/xmlrpc\.php$|^/readme\.html$|^/license\.txt$#', $uri)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}

if (preg_match('#^/behandlingar/([\w-]+)/?$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    require __DIR__ . '/behandlingar.php';
    return true;
}

return false;
