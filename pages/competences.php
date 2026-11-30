<?php
$titrePage = 'Compétences';
$pageActive = 'competences';
$cheminRacine = '../';
$fichierCss = 'competences.css';

$groupesTechnologies = [
    [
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
        'titre' => 'Données et outils',
        'description' => 'Ce que j’utilise pour stocker les données et suivre mon code.',
        'technologies' => [
            ['nom' => 'MySQL', 'icone' => 'mysql.svg'],
            ['nom' => 'MariaDB', 'icone' => 'mariadb.svg'],
            ['nom' => 'Git', 'icone' => 'git.svg'],
        ],
    ],
    [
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

            <aside class="skills-board" aria-label="Vue d’ensemble de mes compétences">
                <div class="skills-board__header">
                    <span>Mon environnement de travail</span>
                    <strong>En évolution constante</strong>
                </div>

                <div class="skills-board__layer">
                    <p>Interface</p>
                    <div><span>HTML</span><span>CSS</span><span>JavaScript</span><span>React</span></div>
                </div>

                <div class="skills-board__layer">
                    <p>Logique</p>
                    <div><span>PHP</span><span>Symfony</span><span>Java</span><span>Flutter</span></div>
                </div>

                <div class="skills-board__layer">
                    <p>Données</p>
                    <div><span>SQL</span><span>MySQL</span><span>MariaDB</span><span>API REST</span></div>
                </div>

                <p class="skills-board__note">
                    J’apprends surtout en concevant des projets complets et en résolvant des problèmes concrets.
                </p>
            </aside>
        </div>
    </section>

    <section class="section skills-domains">
        <div class="container">
            <header class="skills-section-heading">
                <div>
                    <p class="section-kicker">Savoir-faire</p>
                    <h2>Ce que je sais construire</h2>
                </div>
                <p>
                    Mes compétences se développent autour de projets réalisés en cours,
                    en stage et pendant mon temps personnel.
                </p>
            </header>

            <div class="skills-domain-grid">
                <article class="domain-card domain-card--web">
                    <div class="domain-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M4 5h16v12H4zM8 21h8M12 17v4M7 9l2 2-2 2M11 13h4"></path></svg>
                    </div>
                    <p class="domain-card__label">Web</p>
                    <h3>Applications et sites web</h3>
                    <p>Créer des interfaces responsives, connecter une base de données et développer les fonctionnalités côté serveur.</p>
                    <ul class="domain-card__tags">
                        <li>Responsive design</li>
                        <li>CRUD</li>
                        <li>Authentification</li>
                        <li>Architecture MVC</li>
                    </ul>
                    <p class="domain-card__proof"><span>Mis en pratique avec</span> JCook, TaskFlow, Flouflix et All4Sport</p>
                </article>

                <article class="domain-card domain-card--data">
                    <div class="domain-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="7" ry="3"></ellipse><path d="M5 5v6c0 1.7 3.1 3 7 3s7-1.3 7-3V5M5 11v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"></path></svg>
                    </div>
                    <p class="domain-card__label">Données</p>
                    <h3>Bases de données et API</h3>
                    <p>Structurer les données, écrire des requêtes SQL et exploiter des services externes dans une application.</p>
                    <ul class="domain-card__tags">
                        <li>Modélisation</li>
                        <li>SQL</li>
                        <li>MySQL</li>
                        <li>MariaDB</li>
                        <li>API REST</li>
                    </ul>
                </article>

                <article class="domain-card domain-card--desktop">
                    <div class="domain-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="13" rx="2"></rect><path d="M8 21h8M12 17v4"></path></svg>
                    </div>
                    <p class="domain-card__label">Logiciel</p>
                    <h3>Applications de bureau</h3>
                    <p>Développer une application métier avec plusieurs rôles, des écrans de gestion et un suivi des données.</p>
                    <ul class="domain-card__tags">
                        <li>Java</li>
                        <li>JavaFX</li>
                        <li>Logique métier</li>
                    </ul>
                    <p class="domain-card__proof"><span>Mis en pratique avec</span> AP2 Vitality</p>
                </article>

                <article class="domain-card domain-card--mobile">
                    <div class="domain-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="7" y="2" width="10" height="20" rx="2"></rect><path d="M10 5h4M11 18h2"></path></svg>
                    </div>
                    <p class="domain-card__label">Mobile</p>
                    <h3>Interfaces multiplateformes</h3>
                    <p>Reproduire une interface mobile, organiser ses composants et adapter son affichage aux thèmes clair et sombre.</p>
                    <ul class="domain-card__tags">
                        <li>Flutter</li>
                        <li>Dart</li>
                        <li>Composants UI</li>
                    </ul>
                    <p class="domain-card__proof"><span>Mis en pratique avec</span> X Flutter</p>
                </article>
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

            <div class="technology-showcase">
                <div class="technology-showcase__intro">
                    <p class="technology-showcase__eyebrow">Mon environnement</p>
                    <h3>Une stack qui s’adapte au projet.</h3>
                    <p>
                        Je choisis mes outils selon le besoin : une interface web,
                        une application métier, un projet mobile ou une base de données.
                    </p>
                    <span class="technology-showcase__mark" aria-hidden="true">&lt;/&gt;</span>
                </div>

                <div class="technology-groups">
                    <?php foreach ($groupesTechnologies as $groupe): ?>
                        <section class="technology-group">
                            <div class="technology-group__heading">
                                <h3><?= htmlspecialchars($groupe['titre']) ?></h3>
                                <p><?= htmlspecialchars($groupe['description']) ?></p>
                            </div>

                            <div class="technology-list">
                                <?php foreach ($groupe['technologies'] as $technologie): ?>
                                    <div class="technology-card">
                                        <span class="technology-card__icon">
                                            <img
                                                src="../assets/icons/technologies/<?= htmlspecialchars($technologie['icone']) ?>"
                                                alt=""
                                                loading="lazy"
                                            >
                                        </span>
                                        <strong><?= htmlspecialchars($technologie['nom']) ?></strong>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="section skills-method">
        <div class="container">
            <header class="skills-section-heading">
                <div>
                    <p class="section-kicker">Ma méthode</p>
                    <h2>Construire avec une logique claire</h2>
                </div>
                <p>Une manière simple d’avancer, de la compréhension du besoin jusqu’à la vérification du résultat.</p>
            </header>

            <div class="method-grid">
                <article>
                    <span aria-hidden="true">?</span>
                    <h3>Comprendre</h3>
                    <p>Identifier le besoin, les utilisateurs et les fonctionnalités attendues.</p>
                </article>
                <article>
                    <span aria-hidden="true">◇</span>
                    <h3>Structurer</h3>
                    <p>Préparer les données, les écrans et l’organisation générale du projet.</p>
                </article>
                <article>
                    <span aria-hidden="true">&lt;/&gt;</span>
                    <h3>Développer</h3>
                    <p>Construire progressivement avec un code lisible et des composants réutilisables.</p>
                </article>
                <article>
                    <span aria-hidden="true">✓</span>
                    <h3>Vérifier</h3>
                    <p>Tester les parcours importants, corriger les erreurs et améliorer le rendu.</p>
                </article>
            </div>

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
