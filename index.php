<?php
$titrePage = 'Accueil';
$pageActive = 'accueil';
$cheminRacine = '';
$fichierCss = 'home.css';
require __DIR__ . '/components/header.php';
?>

<main>
    <section class="hero" id="accueil">
        <div class="container hero__grid">
            <div class="hero__content">
                <p class="hero__eyebrow">Bonjour, je suis</p>
                <h1>Tom<span>y</span></h1>
                <p class="hero__role">Étudiant BTS SIO SLAM</p>
                <p class="hero__intro">
                    Passionné par le développement web et logiciel, je crée des applications
                    modernes, utiles et performantes.
                </p>

                <div class="hero__actions">
                    <a class="button button--primary" href="pages/apropos.php">En savoir plus</a>
                    <a class="button button--secondary" href="pages/contact.php">Me contacter</a>
                </div>

                <div class="socials" aria-label="Réseaux sociaux">
                    <a href="https://github.com/tomyspelle" target="_blank" rel="noreferrer" aria-label="GitHub">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 .8a11.4 11.4 0 0 0-3.6 22.2c.6.1.8-.2.8-.6v-2.2c-3.4.7-4.1-1.5-4.1-1.5-.5-1.4-1.3-1.8-1.3-1.8-1.1-.7.1-.7.1-.7 1.2.1 1.8 1.2 1.8 1.2 1 1.8 2.8 1.3 3.5 1 .1-.8.4-1.3.7-1.6-2.7-.3-5.5-1.3-5.5-6A4.7 4.7 0 0 1 6 7.4c-.1-.3-.5-1.6.1-3.3 0 0 1-.3 3.1 1.2a10.8 10.8 0 0 1 5.7 0C17 3.8 18 4.1 18 4.1c.6 1.7.2 3 .1 3.3a4.7 4.7 0 0 1 1.2 3.3c0 4.6-2.8 5.7-5.5 6 .4.4.8 1.1.8 2.2v3.5c0 .4.2.7.8.6A11.4 11.4 0 0 0 12 .8Z"/></svg>
                    </a>
                    <a href="https://linkedin.com/in/tomy-spelle-0a470a386" target="_blank" rel="noreferrer" aria-label="LinkedIn">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5.4 7.8H1V22h4.4V7.8ZM3.2 1A2.6 2.6 0 1 0 3.2 6a2.6 2.6 0 0 0 0-5ZM22 13.9c0-4.3-2.3-6.4-5.3-6.4a4.6 4.6 0 0 0-4.2 2.3v-2H8.2V22h4.4v-7c0-1.9.3-3.7 2.7-3.7 2.3 0 2.3 2.2 2.3 3.8V22H22v-8.1Z"/></svg>
                    </a>
                    <a href="mailto:tomyspelle10@gmail.com" aria-label="Envoyer un e-mail">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 4h20a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Zm10 9L2.2 6.5v11h19.6v-11L12 13Zm0-2.4L19 6H5l7 4.6Z"/></svg>
                    </a>
                    <a href="assets/CV%20Recherche%20Alternance%20-%20Étudiant%20BTS%20SIO%20-%20SLAM.pdf" target="_blank" rel="noopener noreferrer" aria-label="Voir mon CV dans un nouvel onglet" title="Voir mon CV">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h8l4 4v16H6V2Zm9 2.4V7h2.6L15 4.4ZM9 11v2h6v-2H9Zm0 4v2h6v-2H9Z"/></svg>
                    </a>
                </div>
            </div>

            <div class="hero__visual" aria-label="Aperçu de code présentant mes compétences">
                <div class="shape shape--circle"></div>
                <div class="code-window">
                    <div class="code-window__bar" aria-hidden="true">
                        <span></span><span></span><span></span>
                    </div>
                    <pre><code><span class="line"><i>1</i><b>function</b> <em>develop</em>() {</span>
                    <span class="line"><i>2</i>  <b>const</b> <em>skills</em> = [</span>
                    <span class="line"><i>3</i>    <strong>"PHP"</strong>, <strong>"Symfony"</strong>,</span>
                    <span class="line"><i>4</i>    <strong>"JavaScript"</strong>, <strong>"SQL"</strong></span>
                    <span class="line"><i>5</i>  ];</span>
                    <span class="line"><i>6</i>  <b>const</b> <em>projects</em> = [</span>
                    <span class="line"><i>7</i>    <strong>"Sites web"</strong>, <strong>"Progiciels"</strong>,</span>
                    <span class="line"><i>8</i>    <strong>"Applications"</strong></span>
                    <span class="line"><i>9</i>  ];</span>
                    <span class="line"><i>10</i>  <b>return</b> { <em>skills</em>, <em>projects</em> };</span>
                    <span class="line"><i>11</i>}</span></code></pre>
                </div>
            </div>
        </div>
    </section>
</main>            
