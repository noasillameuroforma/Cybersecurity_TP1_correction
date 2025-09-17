<?php
// app/Views/layout.php
?><!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>TP sécurisé</title>
    <meta http-equiv="X-Content-Type-Options" content="nosniff">
    <meta http-equiv="X-Frame-Options" content="DENY">
    <meta http-equiv="X-XSS-Protection" content="1; mode=block">
    <meta http-equiv="Content-Security-Policy" content="default-src 'self';">
    <style>body{font-family:system-ui,Segoe UI,Arial;margin:2rem}</style>
</head>
<body>
<div class="container">
<?php
// include view file indicated by $GLOBALS['view_path']
$path = $GLOBALS['view_path'] ?? null;
if ($path && file_exists(__DIR__ . '/' . $path . '.php')) {
    require __DIR__ . '/' . $path . '.php';
} else {
    // if $path isn't set as expected, try to require a default
    echo '<p>Vue introuvable.</p>';
}
?>
</div>
</body>
</html>
