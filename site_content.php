<?php

declare(strict_types=1);

return [
    'ecole' => [
        'label' => 'L’École',
        'intro' => 'Découvrez l’identité, le parcours et les engagements du groupe scolaire Lyhnaso.',
        'children' => [
            'presentation' => [
                'label' => 'Présentation',
                'paragraphs' => [
                    'Le groupe scolaire Hadjan Nankolan Souare, dit Lyhnaso, accueille les élèves de la maternelle au lycée à Kobayah.',
                    'Son environnement réunit des salles de classe, des espaces administratifs, des laboratoires, une salle informatique, une bibliothèque et des espaces sportifs.',
                ],
            ],
            'histoire' => [
                'label' => 'Histoire',
                'paragraphs' => [
                    'Créé en 2002, le groupe scolaire Lyhnaso accueille ses premiers élèves en octobre 2003.',
                    'Depuis son ouverture, l’établissement accompagne les élèves dans leur parcours scolaire et leur préparation aux examens nationaux.',
                ],
            ],
            'vision-valeurs' => [
                'label' => 'Vision et valeurs',
                'paragraphs' => [
                    'Lyhnaso place la réussite, l’épanouissement et la responsabilité des élèves au cœur de son projet éducatif.',
                ],
                'items' => ['Persévérance dans le travail', 'Discipline et respect', 'Accompagnement de chaque élève', 'Ouverture culturelle et esprit d’équipe'],
            ],
            'mot-direction' => [
                'label' => 'Mot de la direction',
                'paragraphs' => [
                    'La direction souhaite construire avec les élèves, les familles et l’équipe éducative un cadre d’apprentissage exigeant, attentif et propice à la réussite.',
                    'Les informations officielles et prises de rendez-vous sont disponibles auprès de l’administration.',
                ],
            ],
        ],
    ],
    'enseignement' => [
        'label' => 'Enseignement',
        'intro' => 'Une continuité pédagogique de la maternelle au lycée, adaptée à chaque étape du développement de l’élève.',
        'children' => [
            'maternelle' => [
                'label' => 'Maternelle',
                'paragraphs' => ['La maternelle accompagne les premiers apprentissages, le langage, la socialisation, la motricité et la découverte du monde dans un cadre sécurisant.'],
            ],
            'primaire' => [
                'label' => 'Primaire',
                'paragraphs' => ['Le primaire consolide les apprentissages fondamentaux : lecture, expression, mathématiques, sciences, culture générale et autonomie.'],
            ],
            'college' => [
                'label' => 'Collège',
                'paragraphs' => ['Le collège approfondit les connaissances, développe les méthodes de travail et prépare progressivement les élèves au BEPC.'],
            ],
            'lycee' => [
                'label' => 'Lycée',
                'paragraphs' => ['Le lycée prépare les élèves au baccalauréat et à la poursuite d’études, avec un accompagnement adapté aux différentes orientations.'],
            ],
        ],
    ],
    'admissions' => [
        'label' => 'Admissions',
        'intro' => 'Retrouvez les étapes utiles pour préparer une demande d’inscription à Lyhnaso.',
        'children' => [
            'procedure-inscription' => [
                'label' => 'Procédure d’inscription',
                'paragraphs' => ['La demande commence par une prise de contact avec l’administration afin de vérifier les places disponibles et les conditions correspondant au niveau de l’élève.'],
                'items' => ['Contacter l’administration', 'Présenter la demande et le niveau souhaité', 'Fournir le dossier demandé', 'Recevoir la confirmation de l’établissement'],
                'registration' => true,
            ],
            'frais-scolarite' => [
                'label' => 'Frais de scolarité',
                'paragraphs' => ['Les frais peuvent évoluer selon l’année scolaire et le niveau. Pour éviter toute information obsolète, les montants officiels sont communiqués directement par l’administration.'],
            ],
            'documents-requis' => [
                'label' => 'Documents requis',
                'paragraphs' => ['La composition du dossier dépend du niveau et de la situation de l’élève. Demandez la liste officielle à l’administration avant tout dépôt.'],
            ],
            'faq' => [
                'label' => 'Questions fréquentes',
                'paragraphs' => ['Les disponibilités, délais, conditions d’admission et modalités de paiement sont confirmés par l’administration pour chaque année scolaire.'],
                'items' => ['Les inscriptions dépendent-elles des places disponibles ? Oui.', 'Puis-je inscrire plusieurs enfants ? Oui, sous réserve des places disponibles.', 'Comment obtenir une réponse précise ? Utilisez la page Contact ou rendez-vous à l’administration.'],
            ],
        ],
    ],
    'vie-scolaire' => [
        'label' => 'Vie scolaire',
        'intro' => 'La vie scolaire complète les apprentissages par des activités, des projets collectifs et des temps forts.',
        'children' => [
            'calendrier' => [
                'label' => 'Calendrier scolaire',
                'paragraphs' => ['Les dates de rentrée, vacances, examens et événements sont publiées après validation par l’établissement. Contactez l’administration pour le calendrier en vigueur.'],
            ],
            'activites-culturelles' => [
                'label' => 'Activités culturelles',
                'paragraphs' => ['Les activités culturelles favorisent l’expression, la curiosité, la lecture, les arts et la découverte du patrimoine.'],
            ],
            'activites-sportives' => [
                'label' => 'Activités sportives',
                'paragraphs' => ['Le sport contribue à la santé, à l’esprit d’équipe, au respect des règles et au dépassement de soi.'],
            ],
            'clubs' => [
                'label' => 'Clubs scolaires',
                'paragraphs' => ['Les clubs offrent aux élèves un espace pour développer leurs centres d’intérêt et conduire des projets en groupe. Leur programmation dépend de l’année scolaire.'],
            ],
            'sorties-pedagogiques' => [
                'label' => 'Sorties pédagogiques',
                'paragraphs' => ['Les sorties pédagogiques prolongent les cours par l’observation, la découverte et la rencontre avec d’autres environnements.'],
            ],
        ],
    ],
    'reussites' => [
        'label' => 'Réussites',
        'intro' => 'Les résultats et distinctions sont publiés après vérification, dans le respect des élèves et des autorisations nécessaires.',
        'children' => [
            'bepc' => [
                'label' => 'BEPC',
                'paragraphs' => ['Les résultats officiels du BEPC seront publiés ici après validation par l’établissement.'],
            ],
            'baccalaureat' => [
                'label' => 'Baccalauréat',
                'paragraphs' => ['Les résultats officiels du baccalauréat seront publiés ici après validation par l’établissement.'],
            ],
            'distinctions' => [
                'label' => 'Distinctions',
                'paragraphs' => ['Cette rubrique présentera les prix, concours et reconnaissances obtenus par la communauté scolaire.'],
            ],
            'excellence-scolaire' => [
                'label' => 'Excellence scolaire',
                'paragraphs' => ['Les parcours remarquables peuvent être valorisés avec l’accord des élèves et de leurs responsables légaux.'],
            ],
        ],
    ],
];
