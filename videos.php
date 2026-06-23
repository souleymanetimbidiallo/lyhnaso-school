<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>Vidéos — Lyhnaso-School</title>
        <link rel="stylesheet" href="site_style.css"/>
    </head>
    <body>
        <div id="corps_page">
            <?php include __DIR__ . '/en_tete.php'; ?>
            <?php include __DIR__ . '/menus.php'; ?>
            <main class="content-page video-page">
                <header class="page-heading">
                    <p class="page-eyebrow">Découvrir Lyhnaso</p>
                    <h1>Vidéos de l’établissement</h1>
                    <p>Présentation en images du groupe scolaire, de son cadre et de son projet éducatif.</p>
                </header>
                <figure>
                    <video controls preload="metadata" poster="videos/lyhnaso-spot.jpg" playsinline aria-label="Spot de présentation du groupe scolaire Lyhnaso">
                        <source src="videos/lyhnaso-spot.mp4" type="video/mp4"/>
                        Votre navigateur ne prend pas en charge la lecture vidéo.
                    </video>
                    <figcaption>Spot de présentation de Lyhnaso</figcaption>
                </figure>
            </main>
            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
