<?php
require_once __DIR__ . '/auth.php';

$newsItems = array_slice(require __DIR__ . '/news_data.php', 0, 3);
$levels = [
    ['name' => 'Maternelle', 'slug' => 'maternelle', 'text' => 'Éveil, langage, motricité et premiers apprentissages.'],
    ['name' => 'Primaire', 'slug' => 'primaire', 'text' => 'Fondamentaux, autonomie et découverte du monde.'],
    ['name' => 'Collège', 'slug' => 'college', 'text' => 'Connaissances, méthodes de travail et préparation au BEPC.'],
    ['name' => 'Lycée', 'slug' => 'lycee', 'text' => 'Préparation au baccalauréat et à la poursuite d’études.'],
];
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>Accueil — Lyhnaso-School</title>
        <meta name="description" content="Découvrez le groupe scolaire Lyhnaso à Kobayah : enseignement de la maternelle au lycée, admissions, vie scolaire et actualités."/>
        <link rel="stylesheet" href="site_style.css"/>
    </head>
    <body>
        <div id="corps_page">
            <?php include __DIR__ . '/en_tete.php'; ?>
            <?php include __DIR__ . '/menus.php'; ?>

            <section class="hero" aria-labelledby="hero-title">
                <div class="hero-content">
                    <p class="hero-eyebrow">De la maternelle au lycée</p>
                    <h1 id="hero-title">Apprendre, grandir et réussir ensemble</h1>
                    <p class="hero-intro">Lyhnaso accompagne chaque élève dans un environnement fondé sur le travail, la discipline et l’épanouissement.</p>
                    <div class="hero-actions">
                        <a href="page.php?slug=procedure-inscription" class="button-link hero-primary-action">Inscrire un élève</a>
                        <a href="page.php?slug=presentation" class="button-link hero-secondary-action">Découvrir l’école</a>
                    </div>
                </div>
                <div class="hero-media">
                    <img src="images/ecole/2.jpg" alt="Entrée du groupe scolaire Lyhnaso" fetchpriority="high"/>
                </div>
            </section>

            <main class="home-page">
                <section class="home-introduction" aria-labelledby="presentation-title">
                    <div class="home-introduction-copy">
                        <p class="page-eyebrow">Bienvenue à Lyhnaso</p>
                        <h2 id="presentation-title">Une école engagée dans la réussite de chaque élève</h2>
                        <p>Le groupe scolaire Hadjan Nankolan Souare accueille les élèves à Kobayah, de la maternelle au lycée. L’établissement associe exigence scolaire, accompagnement et ouverture culturelle.</p>
                        <a href="page.php?slug=presentation" class="text-link">En savoir plus sur l’école <span aria-hidden="true">→</span></a>
                    </div>
                    <dl class="home-facts" aria-label="Lyhnaso en quelques chiffres">
                        <div><dt>2002</dt><dd>année de création</dd></div>
                        <div><dt>4</dt><dd>cycles d’enseignement</dd></div>
                        <div><dt>32</dt><dd>salles de classe</dd></div>
                    </dl>
                </section>

                <section class="home-spot" aria-labelledby="spot-title">
                    <div class="home-spot-copy">
                        <p class="page-eyebrow">Découvrez Lyhnaso</p>
                        <h2 id="spot-title">L’école en 51 secondes</h2>
                        <p>Un aperçu en vidéo de l’établissement, de son cadre et de son engagement auprès des élèves.</p>
                        <a href="videos.php" class="text-link">Voir la page Vidéos <span aria-hidden="true">→</span></a>
                    </div>
                    <div class="home-spot-media">
                        <video controls preload="none" poster="videos/lyhnaso-spot.jpg" playsinline aria-label="Spot de présentation du groupe scolaire Lyhnaso">
                            <source src="videos/lyhnaso-spot.mp4" type="video/mp4"/>
                            Votre navigateur ne prend pas en charge la lecture vidéo.
                        </video>
                    </div>
                </section>

                <section class="home-section" aria-labelledby="levels-title">
                    <header class="home-section-heading">
                        <div>
                            <p class="page-eyebrow">Parcours scolaire</p>
                            <h2 id="levels-title">Un accompagnement à chaque étape</h2>
                        </div>
                        <a href="page.php?slug=enseignement" class="text-link">Voir l’enseignement <span aria-hidden="true">→</span></a>
                    </header>
                    <div class="level-grid">
                        <?php foreach ($levels as $level): ?>
                            <article class="level-card">
                                <span class="level-card-mark" aria-hidden="true"></span>
                                <h3><a href="page.php?slug=<?= e($level['slug']) ?>"><?= e($level['name']) ?></a></h3>
                                <p><?= e($level['text']) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="home-section" id="actualites" aria-labelledby="news-title">
                    <header class="home-section-heading">
                        <div>
                            <p class="page-eyebrow">La vie de l’établissement</p>
                            <h2 id="news-title">Actualités et temps forts</h2>
                        </div>
                        <a href="articles.php" class="text-link">Toutes les actualités <span aria-hidden="true">→</span></a>
                    </header>
                    <div class="news-grid home-news-grid">
                        <?php foreach ($newsItems as $news): ?>
                            <article class="news-card">
                                <a href="<?= e($news['href']) ?>" class="news-card-media" tabindex="-1" aria-hidden="true">
                                    <img src="<?= e($news['image']) ?>" alt="<?= e($news['alt']) ?>" loading="lazy"/>
                                </a>
                                <div class="news-card-content">
                                    <div class="news-card-meta">
                                        <span class="news-category"><?= e($news['category']) ?></span>
                                        <time datetime="<?= e($news['datetime']) ?>"><?= e($news['date']) ?></time>
                                    </div>
                                    <h3><a href="<?= e($news['href']) ?>"><?= e($news['title']) ?></a></h3>
                                    <p><?= e($news['summary']) ?></p>
                                    <a href="<?= e($news['href']) ?>" class="news-read-more">Lire la suite<span class="sr-only"> : <?= e($news['title']) ?></span></a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="home-admission" aria-labelledby="admission-title">
                    <div>
                        <p class="page-eyebrow">Admissions</p>
                        <h2 id="admission-title">Préparer l’inscription de votre enfant</h2>
                        <p>Consultez la procédure et contactez l’administration pour vérifier les places disponibles.</p>
                    </div>
                    <div class="home-admission-actions">
                        <a href="page.php?slug=procedure-inscription" class="button-link">Voir la procédure</a>
                        <a href="contact.php" class="button-link button-link-secondary">Contacter l’école</a>
                    </div>
                </section>
            </main>

            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
