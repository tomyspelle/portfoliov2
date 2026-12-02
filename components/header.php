<?php
// Valeurs par défaut si une page ne définit pas son titre ou son menu actif.
$titrePage = $titrePage ?? 'Portfolio';
$pageActive = $pageActive ?? '';
$cheminRacine = $cheminRacine ?? '';
$fichierCss = $fichierCss ?? '';
$fichierJs = $fichierJs ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio de Tomy, étudiant en BTS SIO SLAM et développeur web.">
    <title><?= htmlspecialchars($titrePage) ?> · Tomy</title>
    <link rel="preload" href="<?= $cheminRacine ?>assets/images/logoTS-header.jpg" as="image" fetchpriority="high">
    <link rel="stylesheet" href="<?= $cheminRacine ?>assets/css/global.css">
    <?php if ($fichierCss !== ''): ?>
        <link rel="stylesheet" href="<?= $cheminRacine ?>assets/css/<?= htmlspecialchars($fichierCss) ?>">
    <?php endif; ?>
    <script src="<?= $cheminRacine ?>assets/js/main.js" defer></script>
    <?php if ($fichierJs !== ''): ?>
        <script src="<?= $cheminRacine ?>assets/js/<?= htmlspecialchars($fichierJs) ?>" defer></script>
    <?php endif; ?>
</head>
<body class="<?= $pageActive === 'accueil' ? 'page-accueil' : '' ?>">
<a class="skip-link" href="#main-content">Aller au contenu</a>
<header class="site-header">
    <div class="container header__inner">
        <a class="logo" href="<?= $cheminRacine ?>index.php" aria-label="Retour à l'accueil">
            <img src="<?= $cheminRacine ?>assets/images/logoTS-header.jpg" alt="" width="240" height="184" decoding="sync" fetchpriority="high">
            <span class="logo__name">Tom<span>y</span></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">
            <span></span><span></span><span></span><span class="sr-only">Ouvrir le menu</span>
        </button>
        <nav class="main-nav" id="main-nav" aria-label="Navigation principale">
            <a class="<?= $pageActive === 'apropos' ? 'is-active' : '' ?>" href="<?= $cheminRacine ?>pages/apropos.php">À propos</a>
            <a class="<?= $pageActive === 'projets' ? 'is-active' : '' ?>" href="<?= $cheminRacine ?>pages/projets.php">Projets</a>
            <a class="<?= $pageActive === 'competences' ? 'is-active' : '' ?>" href="<?= $cheminRacine ?>pages/competences.php">Compétences</a>
            <a class="<?= $pageActive === 'veille' ? 'is-active' : '' ?>" href="<?= $cheminRacine ?>pages/veille.php">Veille technologique</a>
            <a class="<?= $pageActive === 'contact' ? 'is-active' : '' ?>" href="<?= $cheminRacine ?>pages/contact.php">Contact</a>
        </nav>
    </div>
</header>
<div id="main-content"></div>
