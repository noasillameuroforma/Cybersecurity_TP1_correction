<?php
//login.php
function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<h2>Connexion</h2>
<?php if (!empty($message)): ?>
  <p style="color:red;"><?= e($message) ?></p>
<?php endif; ?>
<form method="post" action="<?= e($base . '/login') ?>">
  <label>Nom d'utilisateur: <input type="text" name="username" required></label><br>
  <label>Mot de passe: <input type="password" name="password" required></label><br>
  <input type="hidden" name="csrf_token" value="<?= e($csrf) ?>">
  <button type="submit">Se connecter</button>
</form>
