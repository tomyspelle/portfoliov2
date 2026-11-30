<?php
$titrePage = 'Projets';
$pageActive = 'projets';
$cheminRacine = '../';
$fichierCss = 'projets.css';
$fichierJs = 'projets.js';
require dirname(__DIR__) . '/components/header.php';
require dirname(__DIR__) . '/data/projects.php';

?>

<main>
    <section class="section section--soft projects-section" id="realisations">
        <div class="container">
            <div class="projects-page-heading">
                <p class="section-kicker">Portfolio</p>
                <h1>Mes <span>projets.</span></h1>
            </div>

            <div class="projects-carousel" data-projects-accordion>
                <div class="projects-carousel__viewport" aria-label="Projets interactifs">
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

        <button
            class="image-lightbox__arrow image-lightbox__arrow--previous"
            type="button"
            data-lightbox-previous
            aria-label="Afficher l’image précédente"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m15 18-6-6 6-6" />
            </svg>
        </button>

        <img class="image-lightbox__image" src="" alt="" data-lightbox-preview>

        <button
            class="image-lightbox__arrow image-lightbox__arrow--next"
            type="button"
            data-lightbox-next
            aria-label="Afficher l’image suivante"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="m9 18 6-6-6-6" />
            </svg>
        </button>

        <div class="image-lightbox__details">
            <p class="image-lightbox__caption" data-lightbox-caption></p>
            <p class="image-lightbox__counter" data-lightbox-counter aria-live="polite"></p>
        </div>
    </div>
</dialog>
