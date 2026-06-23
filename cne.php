<?php
require_once __DIR__ . '/auth.php';

$editions = [
    2013 => [
        'stats' => ['220 élèves', '44 collèges', '20 finalistes'],
        'candidates' => [
            'Souleymane Diallo (10e A)',
            'Bintou Kallo (10e A)',
            'Timothée Adoukonou (10e A)',
            'Salematou Camara (10e A)',
            'Mariame Soumah (9e A)',
        ],
        'result' => 'Souleymane Diallo s’est qualifié pour la finale et a terminé 5e du concours national.',
        'photos' => range(4, 9),
    ],
    2014 => [
        'stats' => ['250 élèves', '50 collèges', '10 finalistes'],
        'candidates' => [
            'Sanou Keita (10e A)',
            'Fatoumata Binta Diallo (10e A)',
            'Mariame Soumah (10e A)',
            'Halimatou Soumah (9e A)',
        ],
        'result' => 'Aucun candidat n’a atteint la finale, mais l’équipe s’est distinguée pendant la présélection.',
        'photos' => range(10, 13),
    ],
    2016 => [
        'stats' => ['220 élèves', '44 collèges', '20 finalistes'],
        'candidates' => [
            'Ibrahima Sory Cissé (10e A)',
            'Azizé Chaloub (10e A)',
            'Abdourahmane Kouyaté (10e A)',
            'Nantenin Camara (9e A)',
            'Oumou Diallo (9e A)',
        ],
        'result' => 'Ibrahima Sory Cissé et Azizé Chaloub se sont qualifiés pour la finale. Ils ont terminé respectivement 5e et 18e.',
        'photos' => range(14, 23),
    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>Concours national d’épellation — Lyhnaso-School</title>
        <link rel="stylesheet" href="site_style.css"/>
    </head>

    <body>
        <div id="corps_page">
            <?php include __DIR__ . '/en_tete.php'; ?>
            <?php include __DIR__ . '/menus.php'; ?>

            <main class="content-page cne-page">
                <header class="cne-header">
                    <p class="cne-eyebrow">Concours scolaire</p>
                    <h1>Concours national d’épellation</h1>
                    <p class="cne-lead">
                        Organisé par l’ONG YOUVI (Youth Vision), ce concours national d’orthographe
                        réunit des collégiens de la 7e à la 10e année. Chaque établissement présente
                        une équipe chargée d’épeler, à voix haute, les mots proposés par le jury.
                    </p>
                    <nav class="cne-year-nav" aria-label="Accès rapide aux éditions">
                        <span>Éditions :</span>
                        <?php foreach (array_keys($editions) as $year): ?>
                            <a href="#edition-<?= $year ?>"><?= $year ?></a>
                        <?php endforeach; ?>
                    </nav>
                </header>

                <section class="cne-overview" aria-labelledby="participation-title">
                    <div>
                        <h2 id="participation-title">La participation de LYHNASO</h2>
                        <p>
                            LYHNASO a participé aux éditions 2013, 2014 et 2016. L’école a présenté
                            des candidats à chaque édition et obtenu des places en finale en 2013 et 2016.
                        </p>
                    </div>
                    <div class="cne-overview-gallery">
                        <?php for ($photo = 1; $photo <= 3; $photo++): ?>
                            <?php $filename = str_pad((string) $photo, 2, '0', STR_PAD_LEFT); ?>
                            <a href="images/cne/<?= $filename ?>.jpg" target="_blank" rel="noopener">
                                <img src="images/cne/<?= $filename ?>.jpg"
                                     alt="Présentation du concours national d’épellation — photo <?= $photo ?>"
                                     decoding="async"/>
                            </a>
                        <?php endfor; ?>
                    </div>
                </section>

                <ol class="cne-timeline">
                    <?php foreach ($editions as $year => $edition): ?>
                        <li class="cne-timeline-item" id="edition-<?= $year ?>">
                            <article class="cne-edition-card">
                                <header class="cne-edition-header">
                                    <time class="cne-year" datetime="<?= $year ?>"><?= $year ?></time>
                                    <ul class="cne-stats" aria-label="Chiffres de l’édition <?= $year ?>">
                                        <?php foreach ($edition['stats'] as $stat): ?>
                                            <li><?= htmlspecialchars($stat, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </header>

                                <div class="cne-edition-details">
                                    <div>
                                        <h2>L’équipe LYHNASO</h2>
                                        <ul class="cne-candidates">
                                            <?php foreach ($edition['candidates'] as $candidate): ?>
                                                <li><?= htmlspecialchars($candidate, ENT_QUOTES, 'UTF-8') ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <div class="cne-result">
                                        <h3>Résultat</h3>
                                        <p><?= htmlspecialchars($edition['result'], ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>
                                </div>

                                <div class="cne-gallery" aria-label="Galerie de l’édition <?= $year ?>">
                                    <?php foreach ($edition['photos'] as $index => $photo): ?>
                                        <?php $filename = str_pad((string) $photo, 2, '0', STR_PAD_LEFT); ?>
                                        <a href="images/cne/<?= $filename ?>.jpg" target="_blank" rel="noopener">
                                            <img src="images/cne/<?= $filename ?>.jpg"
                                                 alt="Concours national d’épellation <?= $year ?> — photo <?= $index + 1 ?>"
                                                 loading="lazy" decoding="async"/>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </article>
                        </li>
                    <?php endforeach; ?>
                </ol>

                <p class="cne-thanks">
                    Merci à la direction, aux équipes éducatives ainsi qu’aux familles pour leur soutien
                    et l’encadrement apporté aux candidats.
                </p>
            </main>

            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
