-- migration.sql
CREATE DATABASE IF NOT EXISTS tp_vulnerable CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tp_vulnerable;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB CHARSET=utf8mb4;

-- Insère un admin si absent (mot de passe : admin123 mais stocké haché)
INSERT INTO users (username, password_hash)
SELECT 'admin', '$2y$10$e0NRlJ8g0xqTqzWqk3E/ku2Zq6r0lPGZB/2q8G2d9yQ0ZpYF9XG3a'
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin') LIMIT 1;
