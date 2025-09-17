<?php declare(strict_types=1);

// app/Controllers/AuthController.php
namespace Controllers;

use Core\Controller;
use Models\User;

class AuthController extends Controller
{
    private function csrfToken(): string {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    private function checkCsrf(?string $t): bool {
        return isset($_SESSION['csrf_token']) && is_string($t) && hash_equals($_SESSION['csrf_token'], $t);
    }

    private function s(string $v, int $max=255): string {
        $v = trim($v);
        return mb_strlen($v) > $max ? mb_substr($v, 0, $max) : $v;
    }

    public function login(): void {
        $message = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!$this->checkCsrf($_POST['csrf_token'] ?? null)) {
                $message = 'Requête invalide.';
            } else {
                $username = $this->s((string)($_POST['username'] ?? ''));
                $password = (string)($_POST['password'] ?? '');

                if ($username === '' || $password === '') {
                    $message = 'Veuillez remplir tous les champs.';
                } else {
                    $user = User::findByUsername($username);
                    if ($user && password_verify($password, $user->password_hash)) {
                        session_regenerate_id(true);
                        $_SESSION['user_id']  = $user->id;
                        $_SESSION['username'] = $user->username;
                        $this->redirect('/dashboard'); // pas de "return"
                    } else {
                        $message = 'Identifiants incorrects.';
                    }
                }
            }
        }

        $this->view('login', [
            'message' => $message,
            'csrf'    => $this->csrfToken(),
        ]);
    }

    public function dashboard(): void {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/'); // pas de "return"
        }
        $this->view('dashboard', [
            'username' => $_SESSION['username'] ?? 'Utilisateur',
        ]);
    }

    public function logout(): void {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time()-42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        $this->redirect('/'); // pas de "return"
    }
}
