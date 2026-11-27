<?php
$titrePage = 'Veille technologique';
$pageActive = 'veille';
$cheminRacine = '../';
$fichierCss = 'veille.css';
require dirname(__DIR__) . '/components/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="section-kicker">Veille technologique</p>
            <h1>Suivre les évolutions du web</h1>
            <p>Une veille régulière pour comprendre les nouveautés et faire de meilleurs choix techniques.</p>
        </div>
    </section>

    <section class="section section--dark">
        <div class="container watch">
            <div>
                <p class="section-kicker">Mon sujet</p>
                <h2>L'évolution de PHP et de son écosystème.</h2>
            </div>
            <div>
                <p>Je m'intéresse aux nouvelles versions de PHP, aux évolutions de Symfony et aux bonnes pratiques de sécurité. Je consulte régulièrement la documentation officielle, des articles spécialisés et les annonces des communautés.</p>
                <div class="tag-list">
                    <span>PHP 8+</span>
                    <span>Symfony</span>
                    <span>Cybersécurité</span>
                    <span>Éco-conception</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container about">
            <div>
                <p class="section-kicker">Ma méthode</p>
                <h2>Rechercher, vérifier et tester.</h2>
            </div>
            <div class="about__text">
                <p>Je commence par suivre plusieurs sources, puis je compare les informations importantes avec la documentation officielle.</p>
                <p>Quand un sujet peut être utile dans mes projets, je réalise un petit test afin de mieux comprendre son fonctionnement et ses limites.</p>
            </div>
        </div>
    </section>
</main>
