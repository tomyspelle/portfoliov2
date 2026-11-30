<?php
$titrePage = 'Compétences';
$pageActive = 'competences';
$cheminRacine = '../';
$fichierCss = 'competences.css';
$fichierJs = 'competences.js';

$groupesTechnologies = [
    [
        'id' => 'developpement',
        'couleur' => 'rouge',
        'titre' => 'Développement',
        'description' => 'Les langages et frameworks avec lesquels je construis mes applications.',
        'technologies' => [
            ['nom' => 'PHP', 'icone' => 'php.svg'],
            ['nom' => 'Symfony', 'icone' => 'symfony.svg'],
            ['nom' => 'JavaScript', 'icone' => 'javascript.svg'],
            ['nom' => 'Java', 'icone' => 'java.svg'],
            ['nom' => 'Flutter', 'icone' => 'flutter.svg'],
        ],
    ],
    [
        'id' => 'donnees',
        'couleur' => 'bleu',
        'titre' => 'Données et outils',
        'description' => 'Ce que j’utilise pour concevoir les interfaces, stocker les données et suivre mon code.',
        'technologies' => [
            ['nom' => 'MySQL', 'icone' => 'mysql.svg'],
            ['nom' => 'MariaDB', 'icone' => 'mariadb.svg'],
            ['nom' => 'Git', 'icone' => 'git.svg'],
            ['nom' => 'Figma', 'icone' => 'figma.svg'],
        ],
    ],
    [
        'id' => 'environnements',
        'couleur' => 'orange',
        'titre' => 'Environnements',
        'description' => 'Les systèmes sur lesquels je travaille et je teste mes projets.',
        'technologies' => [
            ['nom' => 'Linux', 'icone' => 'linux.svg'],
            ['nom' => 'Windows', 'icone' => 'windows.svg'],
            ['nom' => 'Android', 'icone' => 'android.svg'],
            ['nom' => 'Apple', 'icone' => 'apple.svg'],
        ],
    ],
];

require dirname(__DIR__) . '/components/header.php';
?>

<main class="skills-page">
    <section class="skills-hero">
        <div class="container skills-hero__grid">
            <div class="skills-hero__content">
                <p class="section-kicker">Compétences</p>
                <h1>Des idées à <span>l’application.</span></h1>
                <p class="skills-hero__intro">
                    Je développe des projets web, mobiles et logiciels en reliant l’interface,
                    la logique métier et les données.
                </p>

                <div class="skills-hero__actions">
                    <a class="button button--primary" href="projets.php">Voir mes projets</a>
                    <a class="text-link" href="#boite-outils">Explorer mes outils</a>
                </div>
            </div>

            <div class="skill-explorer" data-skill-explorer>
                <div class="skill-explorer__stage" aria-live="polite">
                    <article class="skill-scene skill-scene--web is-active" data-skill-scene="0">
                        <div class="skill-scene__title"><small>Web</small><strong>Construire</strong></div>
                        <svg class="skill-scene__art" viewBox="0 0 520 420" aria-hidden="true">
                            <rect class="scene-fill" x="70" y="70" width="380" height="250" rx="20"/>
                            <path d="M70 118h380M108 95h1M134 95h1M160 95h1M145 174l-50 36 50 36M375 174l50 36-50 36M295 160l-70 105"/>
                            <path class="scene-accent" d="M190 350h140M260 320v30"/>
                        </svg>
                        <p>Des interfaces web complètes, responsives et reliées à leurs données.</p>
                    </article>

                    <article class="skill-scene skill-scene--data" data-skill-scene="1" hidden>
                        <div class="skill-scene__title"><small>Données</small><strong>Structurer</strong></div>
                        <svg class="skill-scene__art" viewBox="0 0 520 420" aria-hidden="true">
                            <ellipse class="scene-fill" cx="260" cy="105" rx="150" ry="58"/>
                            <path d="M110 105v190c0 32 67 58 150 58s150-26 150-58V105M110 198c0 32 67 58 150 58s150-26 150-58M110 292c0 32 67 58 150 58s150-26 150-58"/>
                            <circle class="scene-accent" cx="355" cy="285" r="14"/>
                        </svg>
                        <p>Des bases solides et des API bien intégrées aux applications.</p>
                    </article>

                    <article class="skill-scene skill-scene--desktop" data-skill-scene="2" hidden>
                        <div class="skill-scene__title"><small>Logiciel</small><strong>Organiser</strong></div>
                        <svg class="skill-scene__art" viewBox="0 0 520 420" aria-hidden="true">
                            <rect class="scene-fill" x="75" y="62" width="370" height="260" rx="20"/>
                            <path d="M75 118h370M128 92h1M155 92h1M182 92h1M130 165h105v110H130zM270 165h120M270 210h120M270 255h82M185 322v42M120 364h130"/>
                            <path class="scene-accent" d="M150 205h66M150 232h42"/>
                        </svg>
                        <p>Des logiciels métier pensés pour des rôles et des usages concrets.</p>
                    </article>

                    <article class="skill-scene skill-scene--mobile" data-skill-scene="3" hidden>
                        <div class="skill-scene__title"><small>Mobile</small><strong>Adapter</strong></div>
                        <svg class="skill-scene__art" viewBox="0 0 520 420" aria-hidden="true">
                            <rect class="scene-fill" x="155" y="35" width="210" height="350" rx="36"/>
                            <path d="M220 68h80M230 347h60M195 125h130M195 165h78M195 218h130M195 258h105"/>
                            <circle class="scene-accent" cx="320" cy="164" r="30"/>
                        </svg>
                        <p>Des interfaces mobiles cohérentes sur plusieurs tailles et thèmes.</p>
                    </article>
                </div>

                <div class="skill-explorer__options">
                    <article class="skill-option is-active" data-skill-option="0">
                        <button type="button" aria-expanded="true">
                            <span>Web</span>
                            <strong>Applications et sites web</strong>
                            <i aria-hidden="true"></i>
                        </button>
                        <div class="skill-option__content">
                            <p>Créer des interfaces responsives, connecter une base de données et développer les fonctionnalités côté serveur.</p>
                            <ul><li>Responsive</li><li>CRUD</li><li>MVC</li><li>Authentification</li></ul>
                            <small>JCook · TaskFlow · Flouflix · AP3 All4Sport</small>
                        </div>
                    </article>

                    <article class="skill-option" data-skill-option="1">
                        <button type="button" aria-expanded="false">
                            <span>Données</span>
                            <strong>Bases de données et API</strong>
                            <i aria-hidden="true"></i>
                        </button>
                        <div class="skill-option__content" hidden>
                            <p>Structurer les données, écrire des requêtes SQL et exploiter des services externes dans une application.</p>
                            <ul><li>SQL</li><li>MySQL</li><li>MariaDB</li><li>API REST</li></ul>
                            <small>JCook · TaskFlow · Flouflix · AP2 Gestion de frais</small>
                        </div>
                    </article>

                    <article class="skill-option" data-skill-option="2">
                        <button type="button" aria-expanded="false">
                            <span>Logiciel</span>
                            <strong>Applications de bureau</strong>
                            <i aria-hidden="true"></i>
                        </button>
                        <div class="skill-option__content" hidden>
                            <p>Développer une application métier avec plusieurs rôles, des écrans de gestion et un suivi des données.</p>
                            <ul><li>Java</li><li>JavaFX</li><li>Logique métier</li></ul>
                            <small>AP2 Gestion de frais</small>
                        </div>
                    </article>

                    <article class="skill-option" data-skill-option="3">
                        <button type="button" aria-expanded="false">
                            <span>Mobile</span>
                            <strong>Interfaces multiplateformes</strong>
                            <i aria-hidden="true"></i>
                        </button>
                        <div class="skill-option__content" hidden>
                            <p>Reproduire une interface mobile, organiser ses composants et adapter son affichage aux thèmes clair et sombre.</p>
                            <ul><li>Flutter</li><li>Dart</li><li>Composants UI</li></ul>
                            <small>X Flutter</small>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <section class="section skills-toolbox" id="boite-outils">
        <div class="container">
            <header class="skills-section-heading skills-section-heading--dark">
                <div>
                    <p class="section-kicker">Boîte à outils</p>
                    <h2>Les technologies que j’utilise</h2>
                </div>
                <p>Un environnement varié pour choisir les bons outils selon le besoin du projet.</p>
            </header>

            <div class="technology-showcase" data-tech-showcase>
                <aside class="technology-showcase__intro">
                    <div class="technology-showcase__sticky">
                        <p class="technology-showcase__eyebrow">Mon environnement</p>
                        <h3>Mes outils de travail.</h3>
                        <p>
                            Les langages, les bases de données et les systèmes que j’utilise
                            dans mes projets web, logiciels et mobiles.
                        </p>

                        <ol class="technology-index">
                            <?php foreach ($groupesTechnologies as $position => $groupe): ?>
                                <li>
                                    <a href="#tech-<?= htmlspecialchars($groupe['id']) ?>" data-tech-link>
                                        <?= htmlspecialchars($groupe['titre']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                </aside>

                <div class="technology-groups">
                    <?php foreach ($groupesTechnologies as $position => $groupe): ?>
                        <section
                            class="technology-group technology-group--<?= htmlspecialchars($groupe['couleur']) ?>"
                            id="tech-<?= htmlspecialchars($groupe['id']) ?>"
                            data-tech-group
                        >
                            <div class="technology-group__heading">
                                <h3><?= htmlspecialchars($groupe['titre']) ?></h3>
                                <p><?= htmlspecialchars($groupe['description']) ?></p>
                            </div>

                            <div
                                class="technology-carousel"
                                data-tech-carousel
                                data-direction="<?= $position % 2 === 0 ? 'normal' : 'reverse' ?>"
                            >
                                <ul class="technology-list">
                                    <?php foreach ($groupe['technologies'] as $rang => $technologie): ?>
                                        <li class="technology-card" style="--i: <?= $rang ?>">
                                            <span class="technology-card__icon">
                                                <img
                                                    src="../assets/icons/technologies/<?= htmlspecialchars($technologie['icone']) ?>"
                                                    alt=""
                                                    loading="lazy"
                                                >
                                            </span>
                                            <strong><?= htmlspecialchars($technologie['nom']) ?></strong>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section skills-method">
        <div class="container">
            <div class="skills-cta">
                <div>
                    <p class="section-kicker">En pratique</p>
                    <h2>Découvrir ces compétences dans mes projets.</h2>
                </div>
                <a class="button button--primary" href="projets.php">Voir les réalisations</a>
            </div>
        </div>
    </section>
</main>

</body>
</html>
