<?php
$titrePage = 'Projets';
$pageActive = 'projets';
$cheminRacine = '../';
$fichierCss = 'projets.css';
$fichierJs = 'projets.js';
require dirname(__DIR__) . '/components/header.php';
require dirname(__DIR__) . '/data/projects.php';

// Chiffres clés calculés automatiquement à partir de data/projects.php
$nombreProjets = count($projets);
$compteTechnologies = [];
$domaines = [];

foreach ($projets as $projet) {
    foreach ($projet['technologies'] ?? [] as $technologie) {
        $compteTechnologies[$technologie] = ($compteTechnologies[$technologie] ?? 0) + 1;
    }
    $domaines[strtolower($projet['type'])] = true;
}

arsort($compteTechnologies);
$nombreTechnologies = count($compteTechnologies);
$nombreDomaines = count($domaines);
$stackPrincipale = array_slice(array_keys($compteTechnologies), 0, 3);

$echapper = static fn ($valeur): string => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$stackTexte = '["' . implode('", "', array_map($echapper, $stackPrincipale)) . '"]';
$resume = $nombreProjets . ' projets, ' . $nombreTechnologies . ' technologies, ' . $nombreDomaines . ' domaines';
?>

<main>
    <section class="page-hero projects-hero">
        <div class="container projects-hero__grid">
            <div class="projects-hero__text">
                <p class="section-kicker">Portfolio</p>
                <h1>Mes <span>projets.</span></h1>
                <p class="projects-hero__intro">
                    Découvrez les projets que j’ai réalisés en cours, en stage ou pour m’entraîner,
                    ainsi que les technologies utilisées pour chacun.
                </p>
                <div class="projects-hero__actions">
                    <a class="button button--primary" href="#realisations">Voir les réalisations</a>
                    <a class="button button--secondary" href="contact.php">Me contacter</a>
                </div>
            </div>

            <div class="projects-hero__visual">
                <div class="hero-code" role="img" aria-label="Résumé du portfolio : <?= $echapper($resume) ?>">
                    <div class="hero-code__bar" aria-hidden="true"><span></span><span></span><span></span></div>
                    <pre aria-hidden="true"><code><span class="line"><i>1</i><b>const</b> portfolio = {</span><span class="line"><i>2</i>  <em>projets</em>: <?= $nombreProjets ?>,</span><span class="line"><i>3</i>  <em>technologies</em>: <?= $nombreTechnologies ?>,</span><span class="line"><i>4</i>  <em>domaines</em>: <?= $nombreDomaines ?>,</span><span class="line"><i>5</i>  <em>stack</em>: <strong><?= $stackTexte ?></strong>,</span><span class="line"><i>6</i>};</span></code></pre>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--soft projects-section" id="realisations">
        <div class="container">
            <div class="projects-carousel__header">
                <div>
                    <p class="section-kicker">Réalisations</p>
                    <h2>Découvrir mes projets</h2>
                </div>

                <div class="projects-carousel__controls">
                    <button class="carousel-button carousel-button--previous" type="button" aria-label="Afficher les projets précédents">
                        <span aria-hidden="true">‹</span>
                    </button>
                    <span class="carousel-status" aria-live="polite">1 / <?= $nombreProjets ?></span>
                    <button class="carousel-button carousel-button--next" type="button" aria-label="Afficher les projets suivants">
                        <span aria-hidden="true">›</span>
                    </button>
                </div>
            </div>

            <div class="projects-carousel">
                <div class="projects-carousel__viewport" tabindex="0" aria-label="Carrousel de projets">
                    <div class="projects-carousel__track">
                        <?php foreach ($projets as $index => $projet): ?>
                            <?php require dirname(__DIR__) . '/components/project-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--dark projects-cta">
        <div class="container projects-cta__grid">
            <div>
                <p class="section-kicker">Et la suite ?</p>
                <h2>Un projet en tête ? Parlons-en.</h2>
            </div>
            <div>
                <p>
                    Je suis toujours curieux de découvrir de nouvelles idées, de relever de nouveaux défis
                    et d’apprendre au contact de projets concrets.
                </p>
                <a class="button button--primary" href="contact.php">Me contacter</a>
            </div>
        </div>
    </section>
</main>

<dialog class="image-lightbox" id="image-lightbox" aria-label="Aperçu agrandi">
    <div class="image-lightbox__content">
        <button class="image-lightbox__close" type="button" data-lightbox-close>Fermer</button>
        <img class="image-lightbox__image" src="" alt="" data-lightbox-preview>
        <p class="image-lightbox__caption" data-lightbox-caption></p>
    </div>
</dialog>
