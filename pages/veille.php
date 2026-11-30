<?php
$titrePage = 'Veille technologique';
$pageActive = 'veille';
$cheminRacine = '../';
$fichierCss = 'veille.css';
require dirname(__DIR__) . '/components/header.php';
?>

<main class="watch-page">
    <section class="watch-hero">
        <div class="container watch-hero__grid">
            <div class="watch-hero__content">
                <p class="watch-label"><span></span> Veille technologique</p>
                <h1>Lorem ipsum<br><em>dolor sit.</em></h1>
                <p class="watch-hero__lead">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas vitae sapien sed nulla fermentum consequat.</p>
                <div class="watch-hero__meta" aria-label="Informations de la veille">
                    <span>Thème — Lorem</span>
                    <span>Édition — Ipsum</span>
                    <span>Statut — Lorem</span>
                </div>
            </div>

            <div class="watch-visual" aria-hidden="true">
                <div class="watch-visual__grid"></div>
                <div class="watch-visual__orbit watch-visual__orbit--one"></div>
                <div class="watch-visual__orbit watch-visual__orbit--two"></div>
                <div class="watch-visual__core"><span>+</span></div>
                <p>Lorem<br>ipsum</p>
            </div>
        </div>
        <div class="watch-ticker" aria-hidden="true">
            <span>Lorem ipsum</span><i></i><span>Dolor sit amet</span><i></i><span>Consectetur</span><i></i><span>Adipiscing elit</span>
        </div>
    </section>

    <section class="watch-intro container">
        <p class="watch-index">Introduction</p>
        <div>
            <h2>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer vel neque vitae justo pretium faucibus. Sed non massa id lorem tempor commodo. Curabitur tincidunt, felis sed malesuada posuere, nisl augue tristique justo.</p>
        </div>
    </section>

    <section class="watch-focus">
        <div class="container">
            <div class="watch-section-heading">
                <p class="watch-index">Exploration</p>
                <h2>Lorem ipsum<br>dolor sit amet.</h2>
            </div>

            <div class="watch-cards">
                <article class="watch-card watch-card--featured">
                    <div class="watch-card__visual"><span>LO</span></div>
                    <div class="watch-card__body">
                        <p class="watch-card__tag">Lorem / Ipsum</p>
                        <h3>Lorem ipsum dolor sit amet, consectetur.</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus dignissim, neque vitae tincidunt posuere, urna mauris volutpat lorem.</p>
                    </div>
                </article>

                <article class="watch-card">
                    <div class="watch-card__visual watch-card__visual--lines"><span>REM</span></div>
                    <div class="watch-card__body">
                        <p class="watch-card__tag">Dolor / Sit</p>
                        <h3>Aliquam erat volutpat sed vitae.</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse potenti.</p>
                    </div>
                </article>

                <article class="watch-card">
                    <div class="watch-card__visual watch-card__visual--disc"><span>IPS</span></div>
                    <div class="watch-card__body">
                        <p class="watch-card__tag">Amet / Elit</p>
                        <h3>Praesent commodo cursus magna.</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec sed odio dui.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="watch-notes">
        <div class="container watch-notes__grid">
            <div class="watch-notes__heading">
                <p class="watch-index">Journal</p>
                <h2>Notes &<br>observations.</h2>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean lacinia bibendum nulla sed consectetur.</p>
            </div>

            <div class="watch-timeline">
                <article>
                    <time>00.00.0000</time>
                    <div><h3>Lorem ipsum dolor</h3><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla vitae elit libero, a pharetra augue.</p></div>
                </article>
                <article>
                    <time>00.00.0000</time>
                    <div><h3>Consectetur adipiscing</h3><p>Maecenas faucibus mollis interdum. Cras mattis consectetur purus sit amet fermentum.</p></div>
                </article>
                <article>
                    <time>00.00.0000</time>
                    <div><h3>Vestibulum id ligula</h3><p>Donec ullamcorper nulla non metus auctor fringilla. Integer posuere erat a ante venenatis.</p></div>
                </article>
            </div>
        </div>
    </section>

    <section class="watch-end container">
        <p class="watch-index">Conclusion</p>
        <h2>« Lorem ipsum dolor sit amet, consectetur adipiscing elit. »</h2>
        <div class="watch-end__mark" aria-hidden="true">FIN<span>.</span></div>
    </section>
</main>
</body>
</html>
