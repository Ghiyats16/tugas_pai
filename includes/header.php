<?php
$pageTitle = $pageTitle ?? 'Perkembangan Islam di Seluruh Dunia';
$activeNav = $activeNav ?? 'globe';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="Perkembangan masuknya Islam hingga sekarang di 6 benua (3 negara per benua) dengan Globe 3D interaktif.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">
                <span class="brand-dot" aria-hidden="true"></span>
                <span class="brand-title">Perkembangan Islam Dunia</span>
            </a>

            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="index.php" class="nav-link <?= $activeNav === 'globe' ? 'active' : '' ?>">Globe 3D</a>
                <a href="index.php#daftar-benua" class="nav-link">6 Benua</a>
                <a href="linimasa.php" class="nav-link <?= $activeNav === 'linimasa' ? 'active' : '' ?>">Linimasa</a>
            </nav>
        </div>
    </header>
    <main class="site-main">
