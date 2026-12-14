<?php
$titrePage = 'À propos';
$pageActive = 'apropos';
$cheminRacine = '../';
$fichierCss = 'apropos.css';

require dirname(__DIR__) . '/components/header.php';
?>

<main class="about-page">
    <section class="about-presentation">
        <div class="container">
            <div class="about-presentation__top">
                <div class="about-introduction">
                    <p class="section-kicker">À propos</p>
                    <h1>Qui <span>suis-je</span> ?</h1>

                    <div class="about-introduction__text">
                        <p>Je m'appelle Tomy, étudiant en BTS SIO option SLAM.</p>
                        <p>Passionné par le développement web et logiciel, j'aime créer des applications utiles et performantes.</p>
                        <p>Au cours de ma formation, j'ai pu travailler avec différentes technologies et réaliser plusieurs projets variés.</p>
                        <p>Je suis toujours à la recherche de nouvelles connaissances pour progresser et relever de nouveaux défis.</p>
                    </div>
                </div>

                <article class="career-card">
                    <div class="card-title">
                        <span class="card-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m3 8.5 9-4 9 4-9 4-9-4Z"></path>
                                <path d="M7 11v5c3 2 7 2 10 0v-5M21 9v6"></path>
                            </svg>
                        </span>
                        <h2>Mon parcours</h2>
                    </div>

                    <h3>BTS SIO option SLAM</h3>
                    <ul>
                        <li>Développement d'applications web</li>
                        <li>Bases de données SQL</li>
                        <li>Analyse des besoins utilisateurs</li>
                        <li>Gestion de projet</li>
                        <li>Cybersécurité</li>
                        <li>Maintenance et évolution d'applications</li>
                    </ul>
                </article>
            </div>

            <div class="about-stats">
                <div class="stat-item">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="4" y="5" width="16" height="16" rx="2"></rect>
                        <path d="M8 3v4M16 3v4M4 10h16M8 14h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01"></path>
                    </svg>
                    <strong>2ème année</strong>
                    <span>BTS SIO SLAM</span>
                </div>

                <div class="stat-item">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m8 9-4 3 4 3M16 9l4 3-4 3M14 5l-4 14"></path>
                    </svg>
                    <strong>6+</strong>
                    <span>Projets réalisés</span>
                    <span>(scolaires et personnels)</span>
                </div>

                <div class="stat-item">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 5h14v11H5zM3 19h18M8 19l1-3h6l1 3"></path>
                    </svg>
                    <strong>Développeur</strong>
                    <span>Mon objectif professionnel</span>
                </div>

                <div class="stat-item">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M9 18h6M10 22h4M8.5 15.5A7 7 0 1 1 15.5 15.5c-1 .7-1.5 1.4-1.5 2.5h-4c0-1.1-.5-1.8-1.5-2.5Z"></path>
                    </svg>
                    <strong>Par la pratique</strong>
                    <span>Ma façon d'apprendre</span>
                </div>
            </div>

            <div class="about-details">
                <article class="detail-card">
                    <div class="card-title">
                        <span class="card-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="6" width="18" height="14" rx="2"></rect>
                                <path d="M8 6V4h8v2M3 11h18M10 11v2h4v-2"></path>
                            </svg>
                        </span>
                        <h2>Technologies</h2>
                    </div>

                    <div class="technology-list">
                        <div>
                            <span><img src="../assets/icons/technologies/php.svg" alt=""></span>
                            <small>PHP</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/symfony.svg" alt=""></span>
                            <small>Symfony</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/javascript.svg" alt=""></span>
                            <small>JavaScript</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/mysql.svg" alt=""></span>
                            <small>MySQL</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/mariadb.svg" alt=""></span>
                            <small>MariaDB</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/java.svg" alt=""></span>
                            <small>Java</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/flutter.svg" alt=""></span>
                            <small>Flutter</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/dart.svg" alt=""></span>
                            <small>Dart</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/git.svg" alt=""></span>
                            <small>Git</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/linux.svg" alt=""></span>
                            <small>Linux</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/windows.svg" alt=""></span>
                            <small>Windows</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/android.svg" alt=""></span>
                            <small>Android</small>
                        </div>

                        <div>
                            <span><img src="../assets/icons/technologies/apple.svg" alt=""></span>
                            <small>Apple</small>
                        </div>
                    </div>
                </article>

                <article class="detail-card">
                    <div class="card-title">
                        <span class="card-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z"></path>
                            </svg>
                        </span>
                        <h2>Projets</h2>
                    </div>

                    <div class="quality-list">
                        <span>Site vitrine</span>
                        <span>Application mobile</span>
                        <span>Application web</span>
                        <span>Application de bureau</span>
                        <span>Tableau de bord</span>
                        <span>Statistiques</span>
                    </div>
                </article>

                <article class="detail-card">
                    <div class="card-title">
                        <span class="card-icon">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20.8 5.8c-1.8-1.8-4.7-1.8-6.5 0L12 8.1 9.7 5.8a4.6 4.6 0 0 0-6.5 6.5L12 21l8.8-8.7a4.6 4.6 0 0 0 0-6.5Z"></path>
                            </svg>
                        </span>
                        <h2>Centres d'intérêt</h2>
                    </div>

                    <ul class="interest-list">
                        <li>Développement web et logiciel</li>
                        <li>Intelligence artificielle</li>
                        <li>Sport</li>
                        <li>Jeux vidéo</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>
</main>

</body>
</html>
