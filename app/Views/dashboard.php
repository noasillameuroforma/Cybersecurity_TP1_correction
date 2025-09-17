<?php
// app/Views/dashboard.php
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<h2>Tableau de bord</h2>
<p>Bienvenue, <?= e($username) ?> !</p>
<p>Ceci est une page protégée après authentification.</p>
<p><a href="<?= e($base . '/logout') ?>">Se déconnecter</a></p>
