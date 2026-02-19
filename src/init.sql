CREATE DATABASE IF NOT EXISTS blog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blog;
SET NAMES utf8mb4;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME NOT NULL
);

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    user_id INT NOT NULL,
    created_at DATETIME NOT NULL
);

-- Test user: admin / password (hash from password_hash('password', PASSWORD_DEFAULT))
INSERT INTO users (username, password, created_at) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW());

SET @admin_id = LAST_INSERT_ID();

INSERT INTO posts (title, content, user_id, created_at) VALUES
('Первая запись в блоге', 'Добро пожаловать в простой блог на PHP. Здесь нет фреймворков — только процедурный код и прямые запросы к MySQL.', @admin_id, NOW()),
('Как настроить Docker', 'Docker Compose поднимает четыре сервиса: web (PHP-FPM), nginx, mysql и cli с Composer. Инициализация БД выполняется через init.sql при первом запуске.', @admin_id, NOW()),
('Безопасность веб-приложений', 'Используйте prepared statements для защиты от SQL-инъекций и htmlspecialchars для защиты от XSS. Сессии храните надёжно.', @admin_id, NOW()),
('Аутентификация и авторизация', 'Аутентификация — проверка личности (логин и пароль). Авторизация — проверка прав доступа (например, может ли пользователь создавать статьи).', @admin_id, NOW()),
('Простой PHP без фреймворков', 'Иногда достаточно процедурного PHP с include, mysqli и сессиями. Никаких классов, DI и автозагрузки.', @admin_id, NOW()),
('Поиск по блогу', 'На странице search.php используется LIKE с плейсхолдером. Всегда связывайте параметры через mysqli_stmt_bind_param.', @admin_id, NOW());
