<?php
// app/Models/User.php
namespace Models;

use Config\Database;

class User {
    public int $id;
    public string $username;
    public string $password_hash;

    public static function findByUsername(string $username): ?self {
        $pdo = Database::get();
        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        $row = $stmt->fetch();
        if (!$row) return null;
        $u = new self();
        $u->id = (int)$row['id'];
        $u->username = $row['username'];
        $u->password_hash = $row['password_hash'];
        return $u;
    }

    public static function create(string $username, string $password): self {
        $pdo = Database::get();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username, password_hash) VALUES (:username, :hash)');
        $stmt->execute([':username' => $username, ':hash' => $hash]);
        $id = (int)$pdo->lastInsertId();
        $u = new self();
        $u->id = $id;
        $u->username = $username;
        $u->password_hash = $hash;
        return $u;
    }
}
