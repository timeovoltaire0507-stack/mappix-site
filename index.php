<?php
$allowedPages = ['home', 'about', 'services', 'blog', 'contact', 'legal'];
$page = $_GET['page'] ?? 'home';

if (!is_string($page) || !in_array($page, $allowedPages, true)) {
    http_response_code(404);
    $page = 'not-found';
}

require __DIR__ . '/includes/header.php';
require __DIR__ . '/pages/' . $page . '.php';
require __DIR__ . '/includes/footer.php';
