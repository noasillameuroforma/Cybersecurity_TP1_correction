<?php

// public/index.php
declare(strict_types=1);
// si ton projet est servi depuis : 
// http://localhost:8888/euroforma/2_eme_annee-bts_sio/TP_vulnerable_secure/public/
// alors BASE_PATH doit être '/euroforma/2_eme_annee-bts_sio/TP_vulnerable_secure/public'

define('BASE_PATH', '/euroforma/2_eme_annee-bts_sio/TP_vulnerable_secure/public');


// Autoload minimal
spl_autoload_register(function ($class) {
    $path = __DIR__ . '/../app/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($path)) require $path;
});

// Charger .env si présent (silencieux si absent)
if (file_exists(__DIR__ . '/../.env')) {
    if (!class_exists('Core\\Env')) {
        require __DIR__ . '/../app/Core/Env.php';
    }
    \Core\Env::load(__DIR__ . '/../.env');
}

// Démarrage session sécurisé
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', getenv('SESSION_COOKIE_SAMESITE') ?: 'Lax');
if ((int)getenv('SESSION_COOKIE_SECURE') === 1) ini_set('session.cookie_secure', '1');
session_start();

// Récupération et normalisation de la route
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$uri = strtok($uri, '?'); // enlever la query string
// Si ton serveur ajoute un "base" (ex: /projet/public), tu peux définir BASE_PATH ici.
// Par défaut on considère la racine du serveur -> BASE_PATH = ''
 // <-- si tu as un sous-dossier, mets '/sous/dossier'
if (BASE_PATH !== '' && strpos($uri, BASE_PATH) === 0) {
    $uri = substr($uri, strlen(BASE_PATH));
}
$route = '/' . trim($uri, '/');
if ($route === '') $route = '/';

// Routes simples
if ($route === '/' || $route === '/login') {
    $controller = new Controllers\AuthController();
    $controller->login();
    exit;
}
if ($route === '/logout') {
    $controller = new Controllers\AuthController();
    $controller->logout();
    exit;
}
if ($route === '/dashboard') {
    $controller = new Controllers\AuthController();
    $controller->dashboard();
    exit;
}

// fallback: 404
http_response_code(404);
echo '404 - Page non trouvée';
