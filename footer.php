<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$schoolAddress = trim((string) (getenv('SCHOOL_ADDRESS') ?: 'Kobayah, commune de Ratoma, Conakry, Guinée'));
$schoolPhone = trim((string) (getenv('SCHOOL_PHONE') ?: ''));
$schoolEmail = trim((string) (getenv('SCHOOL_EMAIL') ?: ''));
$schoolHours = trim((string) (getenv('SCHOOL_HOURS') ?: 'Contactez l’administration pour confirmer les horaires d’accueil.'));

$socialLinks = array_filter([
    'Facebook' => getenv('SCHOOL_FACEBOOK_URL') ?: null,
    'YouTube' => getenv('SCHOOL_YOUTUBE_URL') ?: null,
    'X' => getenv('SCHOOL_X_URL') ?: null,
], static fn ($url): bool => is_string($url) && filter_var($url, FILTER_VALIDATE_URL) !== false);
?>
<footer class="global-footer" id="actualites">
    <div class="footer-grid">
        <section>
            <h2>Coordonnées</h2>
            <address>
                <strong>GS Hadja Nankolan Souare</strong><br/>
                <?= e($schoolAddress) ?>
            </address>
            <?php if ($schoolPhone !== ''): ?>
                <p><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', $schoolPhone)) ?>"><?= e($schoolPhone) ?></a></p>
            <?php endif; ?>
            <?php if ($schoolEmail !== '' && filter_var($schoolEmail, FILTER_VALIDATE_EMAIL)): ?>
                <p><a href="mailto:<?= e($schoolEmail) ?>"><?= e($schoolEmail) ?></a></p>
            <?php endif; ?>
            <a href="contact.php">Nous écrire</a>
        </section>

        <nav aria-label="Navigation de pied de page">
            <h2>Navigation rapide</h2>
            <ul>
                <li><a href="page.php?slug=presentation">Présentation</a></li>
                <li><a href="page.php?slug=admissions">Admissions</a></li>
                <li><a href="articles.php">Actualités</a></li>
                <li><a href="images.php">Galerie</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>

        <section>
            <h2>Horaires</h2>
            <p><?= e($schoolHours) ?></p>
            <a href="page.php?slug=calendrier">Calendrier scolaire</a>
        </section>

        <section>
            <h2>Réseaux sociaux</h2>
            <?php if ($socialLinks !== []): ?>
                <ul class="footer-social-links">
                    <?php foreach ($socialLinks as $label => $url): ?>
                        <li><a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Les liens vers les comptes officiels seront publiés après validation.</p>
            <?php endif; ?>
        </section>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> Lyhnaso-School. Tous droits réservés.</p>
        <a href="page.php?slug=vision-valeurs">Vision et valeurs</a>
    </div>
</footer>
