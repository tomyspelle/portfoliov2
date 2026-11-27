<?php
$titrePage = 'Compétences';
$pageActive = 'competences';
$cheminRacine = '../';
$fichierCss = 'competences.css';
require dirname(__DIR__) . '/components/header.php';
?>

<main>
    <section class="page-hero">
        <div class="container">
            <p class="section-kicker">Compétences</p>
            <h1>Mes outils et technologies</h1>
            <p>Les connaissances que je développe pendant ma formation et dans mes projets personnels.</p>
        </div>
    </section>

    <section class="section">
        <div class="container skills">
            <div class="skills__intro">
                <p class="section-kicker">Savoir-faire</p>
                <h2>Une base technique orientée développement web.</h2>
                <p>Cette liste évoluera au fil de mes apprentissages et de mes futurs projets.</p>
            </div>
            <div class="skills__groups">
                <article>
                    <span>01</span>
                    <h3>Front-end</h3>
                    <p>HTML, CSS, JavaScript et responsive design</p>
                </article>

                <article>
                    <span>02</span>
                    <h3>Back-end</h3>
                    <p>PHP, Symfony, API REST et architecture MVC</p>
                </article>

                <article>
                    <span>03</span>
                    <h3>Base de données</h3>
                    <p>MySQL, SQL et modélisation de données</p>
                </article>

                <article>
                    <span>04</span>
                    <h3>Outils</h3>
                    <p>Git, GitHub, Linux, VS Code et Figma</p>
                </article>
            </div>
        </div>
    </section>
</main>
