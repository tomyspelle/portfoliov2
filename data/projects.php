<?php
// Les projets présentés ici correspondent à des réalisations réelles.
// Les liens privés ne sont pas affichés afin d'éviter un accès refusé aux visiteurs.
$projets = [
    [
        'titre' => 'Gestionnaire de tâches',
        'nom_court' => 'TaskFlow',
        'type' => 'Projet de stage',
        'description' => 'Une application permettant d’organiser des tâches et de suivre leur avancement.',
        'technologies' => ['PHP', 'MySQL', 'CSS'],
        'couleur' => 'sky',
        'image' => 'assets/screens/taskflow/taskflow.png',
        'image_style' => 'logo',
        'points' => [
            'Organisation des tâches dans une interface centralisée',
            'Suivi de l’avancement du travail',
            'Projet réalisé pendant mon stage',
        ],
        'screens' => [
            [
                'src' => 'assets/screens/taskflow/accueil.png',
                'alt' => 'Page d’accueil de TaskFlow',
            ],
            [
                'src' => 'assets/screens/taskflow/taches.png',
                'alt' => 'Tableau de gestion des tâches de TaskFlow',
            ],
        ],
    ],
    [
        'titre' => 'Site de restaurant',
        'nom_court' => 'JCook',
        'type' => 'Exercice scolaire',
        'description' => 'Un site pour un restaurant fictif avec carte, réservations, horaires d’ouverture et espace d’administration.',
        'technologies' => ['PHP', 'MariaDB', 'CSS', 'XAMPP'],
        'couleur' => 'yellow',
        'image' => 'assets/screens/jcook/jcook.svg',
        'image_style' => 'logo',
        'vedette' => true,
        'points' => [
            'Consultation de la carte et des horaires des restaurants',
            'Gestion des réservations et des comptes utilisateurs',
            'Espace administrateur avec CRUD des articles, catégories et restaurants',
        ],
        'screen_groups' => [
            [
                'title' => 'Côté visiteur',
                'screens' => [
                    [
                        'src' => 'assets/screens/jcook/accueil.jpg',
                        'alt' => 'Page d’accueil du site JCook',
                    ],
                    [
                        'src' => 'assets/screens/jcook/carte.png',
                        'alt' => 'Consultation de la carte du restaurant JCook',
                    ],
                    [
                        'src' => 'assets/screens/jcook/demande-reservation.png',
                        'alt' => 'Demande et suivi d’une réservation dans JCook',
                    ],
                ],
            ],
            [
                'title' => 'Administration',
                'screens' => [
                    [
                        'src' => 'assets/screens/jcook/gestion-reservation.png',
                        'alt' => 'Gestion administrative des réservations dans JCook',
                    ],
                    [
                        'src' => 'assets/screens/jcook/gestion-categorie.png',
                        'alt' => 'Liste des catégories administrables dans JCook',
                    ],
                    [
                        'src' => 'assets/screens/jcook/gestion-categorie2.png',
                        'alt' => 'Modification d’une catégorie dans JCook',
                    ],
                ],
            ],
        ],
    ],
    [
        'titre' => 'Interface inspirée de X',
        'nom_court' => 'X Flutter',
        'type' => 'Exercice scolaire',
        'description' => 'Une reproduction de l’interface de X réalisée avec Flutter uniquement pour m’entraîner.',
        'technologies' => ['Flutter', 'Dart'],
        'couleur' => 'mono',
        'image_style' => 'x-clone',
        'points' => [
            'Reproduction visuelle réalisée comme exercice scolaire',
            'Découverte et pratique de Flutter et du langage Dart',
            'Projet sans objectif de copie commerciale',
        ],
        'screens_layout' => 'side-by-side',
        'screens' => [
            [
                'src' => 'assets/screens/x-flutter/accueil.png',
                'alt' => 'Fil d’actualité du projet X Flutter en thème sombre',
                'portrait' => true,
            ],
            [
                'src' => 'assets/screens/x-flutter/accueil-light.png',
                'alt' => 'Fil d’actualité du projet X Flutter en thème clair',
                'portrait' => true,
            ],
        ],
    ],
    [
        'titre' => 'Flouflix',
        'nom_court' => 'Flouflix',
        'type' => 'Projet personnel',
        'description' => 'Une application inspirée de Netflix, réalisée pour m’entraîner avec React et JavaScript en utilisant l’API TMDB.',
        'technologies' => ['React', 'JavaScript', 'API TMDB'],
        'couleur' => 'red',
        'image' => 'assets/screens/flouflix/flouflix.png',
        'image_style' => 'logo-dark',
        'points' => [
            'Recherche de films à partir des données de l’API TMDB',
            'Consultation des films par genre et affichage de leurs détails',
            'Projet réalisé pour pratiquer React, JavaScript et les appels à une API',
        ],
        'screens' => [
            [
                'src' => 'assets/screens/flouflix/accueil.png',
                'alt' => 'Page d’accueil et recherche de films de Flouflix',
            ],
            [
                'src' => 'assets/screens/flouflix/film.jpg',
                'alt' => 'Liste des films dans Flouflix',
            ],
            [
                'src' => 'assets/screens/flouflix/filmdetail.jpg',
                'alt' => 'Page de détails d’un film dans Flouflix',
            ],
            [
                'src' => 'assets/screens/flouflix/genre.jpg',
                'alt' => 'Sélection des films par genre dans Flouflix',
            ],
        ],
    ],
    [
        'titre' => 'AP2 Gestion de frais',
        'nom_court' => 'AP2 Gestion de frais',
        'type' => 'Projet scolaire AP2',
        'description' => 'Une application Java et JavaFX consacrée à la gestion de frais, réalisée dans le cadre de l’AP2.',
        'technologies' => ['Java', 'JavaFX', 'MariaDB'],
        'couleur' => 'green',
        'image' => 'assets/screens/ap2/logo.png',
        'image_style' => 'logo-dark',
        'points' => [
            'Saisie et consultation des fiches de frais par les visiteurs',
            'Traitement, modification et validation des fiches par les comptables',
            'Suivi des différents états et export des fiches au format PDF',
        ],
        'screen_groups' => [
            [
                'title' => 'Vue visiteur',
                'screens' => [
                    [
                        'src' => 'assets/screens/ap2/vue-visiteur.png',
                        'alt' => 'Saisie d’une fiche de frais par un visiteur',
                    ],
                    [
                        'src' => 'assets/screens/ap2/fiches-visiteur.png',
                        'alt' => 'Consultation des fiches de frais par un visiteur',
                    ],
                    [
                        'type' => 'pdf',
                        'src' => 'assets/screens/ap2/fiche-frais-NRD-000-01-11-2026.pdf',
                        'alt' => 'Fiche de frais exportée au format PDF',
                    ],
                ],
            ],
            [
                'title' => 'Vue comptable',
                'screens' => [
                    [
                        'src' => 'assets/screens/ap2/vue-comptable.png',
                        'alt' => 'Liste des fiches de frais à traiter par un comptable',
                    ],
                    [
                        'src' => 'assets/screens/ap2/modif-comptable.png',
                        'alt' => 'Modification et validation d’une fiche de frais par un comptable',
                    ],
                ],
            ],
        ],
    ],
    [
        'titre' => 'AP3 All4Sport',
        'nom_court' => 'AP3 All4Sport',
        'type' => 'Projet scolaire AP3',
        'description' => 'Une plateforme e-commerce consacrée aux articles de sport, réalisée en équipe dans le cadre de l’AP3.',
        'technologies' => ['Symfony', 'React', 'MySQL'],
        'couleur' => 'orange',
        'image' => 'assets/screens/ap3/all4sport-logo.png',
        'image_style' => 'logo-dark-crop',
        'points' => [
            'Catalogue de produits avec navigation et filtres par sport',
            'Gestion du compte utilisateur et du panier',
            'Espace d’administration pour créer et modifier les produits',
        ],
        'screen_groups' => [
            [
                'title' => 'Boutique',
                'screens' => [
                    [
                        'src' => 'assets/screens/ap3/accueil.jpg',
                        'alt' => 'Page d’accueil de la boutique AP3 All4Sport',
                    ],
                    [
                        'src' => 'assets/screens/ap3/accueil2.jpg',
                        'alt' => 'Univers et marques proposés sur AP3 All4Sport',
                    ],
                    [
                        'src' => 'assets/screens/ap3/accueil3.jpg',
                        'alt' => 'Produits mis en avant sur la page d’accueil AP3 All4Sport',
                    ],
                    [
                        'src' => 'assets/screens/ap3/tous-les-sports.jpg',
                        'alt' => 'Liste des sports disponibles sur AP3 All4Sport',
                    ],
                    [
                        'src' => 'assets/screens/ap3/football.jpg',
                        'alt' => 'Catalogue de produits de football avec filtres',
                    ],
                    [
                        'src' => 'assets/screens/ap3/compte.png',
                        'alt' => 'Page de connexion et de création de compte AP3 All4Sport',
                    ],
                    [
                        'src' => 'assets/screens/ap3/panier.png',
                        'alt' => 'Panier d’achat de la boutique AP3 All4Sport',
                    ],
                ],
            ],
            [
                'title' => 'Administration',
                'screens' => [
                    [
                        'src' => 'assets/screens/ap3/gestion-produits.png',
                        'alt' => 'Gestion du catalogue de produits AP3 All4Sport',
                    ],
                    [
                        'src' => 'assets/screens/ap3/creation-produits.png',
                        'alt' => 'Formulaire de création d’un produit AP3 All4Sport',
                    ],
                ],
            ],
        ],
    ],
];
