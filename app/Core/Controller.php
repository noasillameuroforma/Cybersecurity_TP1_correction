<?php
// app/Core/Controller.php
// namespace Core;

// class Controller {
//     protected function view(string $path, array $data = []): void {
//         extract($data, EXTR_SKIP);
//         // expose $path for layout to include the correct view
//         $GLOBALS['view_path'] = $path;
//         require __DIR__ . '/../Views/layout.php';
//     }

//     protected function redirect(string $url): void {
//         header('Location: ' . $url);
//         exit;
//     }
// }



namespace Core;

class Controller {
    /** Construit une URL absolue: http(s)://host:port + BASE_PATH + $path */
    protected function absUrl(string $path): string {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host   = $_SERVER['HTTP_HOST'] ?? 'localhost'; // inclut le port (ex: localhost:8888)
        $base   = \defined('BASE_PATH') ? rtrim(\BASE_PATH, '/') : '';
        return $scheme . '://' . $host . $base . $path;
    }

    /** Rend une vue et expose $base (URL absolue) aux templates */
    protected function view(string $path, array $data = []): void {
        $data['base'] = $this->absUrl(''); // ex: http://localhost:8888/.../public
        extract($data, EXTR_SKIP);
        $GLOBALS['view_path'] = $path;
        require __DIR__ . '/../Views/layout.php';
    }

    /** Redirection HTTP vers URL absolue */
    protected function redirect(string $path): void {
        header('Location: ' . $this->absUrl($path)); // $path ex: '/dashboard'
        exit;
    }
}

