<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Лабораторна робота №4';
}
if (!isset($activePage)) {
    $activePage = '';
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> — Лабораторна робота №4</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="page-header">
        <div class="container">
            <p class="lab-label">Лабораторна робота №4 &middot; Варіант 6</p>
            <h1>Передача імені користувача через сесії та cookies</h1>
            <nav class="site-nav" aria-label="Навігація по сторінках">
                <a href="index.php" class="<?= $activePage === 'index' ? 'active' : '' ?>">Головна (форма)</a>
                <a href="profile.php" class="<?= $activePage === 'profile' ? 'active' : '' ?>">Профіль користувача</a>
                <a href="compare.php" class="<?= $activePage === 'compare' ? 'active' : '' ?>">Порівняння сесій і cookies</a>
                <a href="info.php" target="_blank">phpinfo()</a>
            </nav>
        </div>
    </header>
    <main id="content" class="container">
