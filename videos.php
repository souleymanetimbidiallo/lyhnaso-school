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
                <h1>Vidéos de l’établissement</h1>
                <figure>
                    <video controls preload="metadata" poster="videos/hommage.jpg">
                        <source src="videos/hommage.mp4" type="video/mp4"/>
                        Votre navigateur ne prend pas en charge la lecture vidéo.
                    </video>
                    <figcaption>Hommage à l’établissement</figcaption>
                </figure>
            </main>
            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
