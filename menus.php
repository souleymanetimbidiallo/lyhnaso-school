<?php
require_once __DIR__ . '/auth.php';
$menuUser = current_user();
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!-- Le menu -->
    <div id="menu_navigation">
        <nav aria-label="Navigation principale">
            <ul>
                <li><a href="index.php" <?= $currentPage === 'index.php' ? 'aria-current="page"' : '' ?>>Accueil</a></li>
                <li><a href="images.php" <?= $currentPage === 'images.php' ? 'aria-current="page"' : '' ?>>Images</a></li>
                <li><a href="videos.php" <?= $currentPage === 'videos.php' ? 'aria-current="page"' : '' ?>>Vidéos</a></li>
                <li><a href="articles.php" <?= $currentPage === 'articles.php' ? 'aria-current="page"' : '' ?>>Articles</a></li>
                <li><a href="contact.php" <?= $currentPage === 'contact.php' ? 'aria-current="page"' : '' ?>>Contact</a></li>
                <?php if ($menuUser === null): ?>
                    <li class="menu-auth-start"><a href="connexion.php" <?= $currentPage === 'connexion.php' ? 'aria-current="page"' : '' ?>>Inscription</a></li>
                    <li><a href="login.php" <?= $currentPage === 'login.php' ? 'aria-current="page"' : '' ?>>Connexion</a></li>
                <?php else: ?>
                    <li class="menu-account">
                        <span class="menu-user">Bonjour <strong><?= e($menuUser['prenom']) ?></strong></span>
                        <form method="post" action="logout.php" class="menu-form">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>
                            <button type="submit">Déconnexion</button>
                        </form>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
