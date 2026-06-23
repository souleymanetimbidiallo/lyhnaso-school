<?php
require_once __DIR__ . '/auth.php';

$menuUser = current_user();
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
$currentSlug = $currentPage === 'page.php' ? (string) ($_GET['slug'] ?? '') : '';
$siteContent = require __DIR__ . '/site_content.php';
?>
<div id="menu_navigation">
    <button class="mobile-menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation">
        <span class="hamburger-icon" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
        </span>
        <span>Menu</span>
    </button>
    <nav id="primary-navigation" aria-label="Navigation principale">
        <ul class="primary-menu">
            <li><a href="index.php" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Accueil</a></li>

            <?php foreach (['ecole', 'enseignement', 'admissions', 'vie-scolaire'] as $menuGroupSlug): ?>
                <?php
                $menuGroup = $siteContent[$menuGroupSlug];
                $menuLabel = $menuGroupSlug === 'enseignement' ? 'Cycles' : $menuGroup['label'];
                $menuGroupIsActive = $currentSlug === $menuGroupSlug
                    || isset($menuGroup['children'][$currentSlug])
                    || ($menuGroupSlug === 'vie-scolaire' && in_array($currentPage, ['images.php', 'videos.php'], true));
                ?>
                <li class="has-submenu <?= $menuGroupIsActive ? 'is-active' : '' ?>">
                    <span class="nav-parent-row">
                        <a href="page.php?slug=<?= e($menuGroupSlug) ?>" <?= $menuGroupIsActive ? 'aria-current="page"' : '' ?>><?= e($menuLabel) ?></a>
                        <button class="submenu-toggle" type="button" aria-expanded="false" aria-controls="submenu-<?= e($menuGroupSlug) ?>">
                            <span class="sr-only">Ouvrir le menu <?= e($menuGroup['label']) ?></span>
                            <span aria-hidden="true">▾</span>
                        </button>
                    </span>
                    <ul class="submenu" id="submenu-<?= e($menuGroupSlug) ?>">
                        <?php foreach ($menuGroup['children'] as $childSlug => $child): ?>
                            <li><a href="page.php?slug=<?= e($childSlug) ?>" <?= $currentSlug === $childSlug ? 'aria-current="page"' : '' ?>><?= e($child['label']) ?></a></li>
                        <?php endforeach; ?>
                        <?php if ($menuGroupSlug === 'vie-scolaire'): ?>
                            <li class="submenu-separator" aria-hidden="true"></li>
                            <li><a href="images.php" <?= $currentPage === 'images.php' ? 'aria-current="page"' : '' ?>>Galerie photos</a></li>
                            <li><a href="videos.php" <?= $currentPage === 'videos.php' ? 'aria-current="page"' : '' ?>>Galerie vidéos</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php endforeach; ?>

            <li><a href="articles.php" <?= $currentPage === 'articles.php' ? 'aria-current="page"' : '' ?>>Actualités</a></li>

            <?php $successGroup = $siteContent['reussites']; ?>
            <?php $successIsActive = $currentSlug === 'reussites' || isset($successGroup['children'][$currentSlug]); ?>
            <li class="has-submenu <?= $successIsActive ? 'is-active' : '' ?>">
                <span class="nav-parent-row">
                    <a href="page.php?slug=reussites" <?= $successIsActive ? 'aria-current="page"' : '' ?>>Réussites</a>
                    <button class="submenu-toggle" type="button" aria-expanded="false" aria-controls="submenu-reussites">
                        <span class="sr-only">Ouvrir le menu Réussites</span>
                        <span aria-hidden="true">▾</span>
                    </button>
                </span>
                <ul class="submenu" id="submenu-reussites">
                    <?php foreach ($successGroup['children'] as $childSlug => $child): ?>
                        <li><a href="page.php?slug=<?= e($childSlug) ?>" <?= $currentSlug === $childSlug ? 'aria-current="page"' : '' ?>><?= e($child['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </li>

            <li><a href="contact.php" <?= $currentPage === 'contact.php' ? 'aria-current="page"' : '' ?>>Contact</a></li>

            <?php if ($menuUser === null): ?>
                <li class="member-entry"><a href="login.php" class="member-link" <?= $currentPage === 'login.php' ? 'aria-current="page"' : '' ?>>Espace membre</a></li>
            <?php else: ?>
                <li class="menu-account">
                    <span class="menu-user" title="Connecté en tant que <?= e($menuUser['prenom']) ?>"><?= e($menuUser['prenom']) ?></span>
                    <form method="post" action="logout.php" class="menu-form">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>
                        <button type="submit" aria-label="Se déconnecter">Sortir</button>
                    </form>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>
<script src="site_javascript.js" defer></script>
