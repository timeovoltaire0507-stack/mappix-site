<?php
$pages = [
    'home' => 'Accueil',
    'about' => 'À propos',
    'services' => 'Services',
    'blog' => 'Blog',
    'contact' => 'Contact',
    'legal' => 'Mentions légales',
];
$currentPage = $page ?? 'home';
$pageTitle = $pages[$currentPage] ?? 'Page introuvable';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Mappix — solutions numériques, services et actualités.">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | Mappix</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php?page=home" aria-label="Mappix, accueil">Mappix<span>.</span></a>
        <nav class="main-nav" aria-label="Navigation principale">
            <?php foreach ($pages as $slug => $label): ?>
                <?php if ($slug !== 'legal'): ?>
                    <a href="index.php?page=<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>"
                       <?= $currentPage === $slug ? 'aria-current="page"' : '' ?>>
                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main class="container main-content">
