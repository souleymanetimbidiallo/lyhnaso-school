<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>Accueil — Lyhnaso-School</title>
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
                        <a href="connexion.php" class="button-link hero-primary-action">Inscrire un élève</a>
                        <a href="page.php?slug=presentation" class="button-link hero-secondary-action">Découvrir l’école</a>
                    </div>
                </div>
                <div class="hero-media">
                    <img src="images/ecole/2.jpg" alt="Entrée du groupe scolaire Lyhnaso" fetchpriority="high"/>
                </div>
            </section>

            <main class="home-layout">
                <nav id="sommaire" aria-label="Sommaire de la page">
                    <h2>Sommaire</h2>
                    <ul>
                        <li><a href="#presentation-ecole">Présentation de l’école</a></li>
                        <li><a href="#auteur">À propos de l’auteur</a></li>
                        <li><a href="#actualites">Actualités</a></li>
                    </ul>
                </nav>

                <article id="presentation-ecole">
                    <h1><img src="images/icone.jpg" class="ico_categorie" alt=""/>Le temple du savoir</h1>
                    <h2>Présentation de l’école</h2>
                    <p>Le groupe scolaire Hadja Nankolan Souare, dit « Lyhnaso », est un établissement scolaire accueillant les niveaux maternelle, primaire, collège et lycée.</p>
                    <p>Créé en 2002 par Mamady Kaba, Lyhnaso reçoit ses premiers élèves en octobre 2003. L’établissement vise à améliorer l’avenir et la vision de tous ceux qui le fréquentent.</p>
                    <p>Situé à Kobayah, non loin de la mosquée Kinifi, il s’étend sur un terrain d’environ 1 000 m² et comprend deux bâtiments de quatre niveaux.</p>
                    <p>L’enceinte comprend notamment un terrain de football et de basketball, une cour de récréation, 32 salles de classe, cinq bureaux administratifs, deux laboratoires, une salle informatique, une cantine et une bibliothèque.</p>
                    <p>La réussite et l’épanouissement des élèves sont au cœur du travail de ses enseignants et encadreurs.</p>
                    <blockquote>« La persévérance dans le travail et la discipline égale succès. »</blockquote>
                </article>

                <aside id="auteur">
                    <h2>À propos de l’auteur</h2>
                    <img src="images/photo.jpg" alt="Portrait de Souleymane SD Diallo" class="author-photo"/>
                    <p>Souleymane SD Diallo est un ancien élève du GS Lyhnaso et administrateur du site Lyhnaso-School.</p>
                    <ul class="social-list" aria-label="Réseaux sociaux">
                        <li><img src="images/facebook.jpg" alt="Facebook"/></li>
                        <li><img src="images/twitter.jpg" alt="Twitter"/></li>
                        <li><img src="images/gmail.jpg" alt="E-mail"/></li>
                        <li><img src="images/youtube.jpg" alt="YouTube"/></li>
                    </ul>
                </aside>
            </main>

            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
