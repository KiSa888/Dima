CREATE DATABASE IF NOT EXISTS transit;
USE transit;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    route VARCHAR(150) NOT NULL,
    travel_date VARCHAR(10) NOT NULL,
    payment VARCHAR(50) NOT NULL,
    status ENUM('Новая','Идет обучение','Обучение завершено') DEFAULT 'Новая',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    text TEXT NOT NULL,
    FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE
);

-- Админ: логин Admin, пароль KorokNET
INSERT IGNORE INTO users (login, password, fullname, phone, email, role) 
VALUES ('Admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Администратор', '8(000)000-00-00', 'admin@transit.ru', 'admin');

---
CREATE DATABASE IF NOT EXISTS transit;
USE transit;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    route VARCHAR(150) NOT NULL,
    travel_date VARCHAR(10) NOT NULL,
    payment VARCHAR(50) NOT NULL,
    status ENUM('Новая заявка','В пути','Поездка завершена') DEFAULT 'Новая заявка',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    text TEXT NOT NULL,
    FOREIGN KEY (request_id) REFERENCES requests(id) ON DELETE CASCADE
);

-- Админ: логин Admin, пароль KorokNET
INSERT IGNORE INTO users (login, password, fullname, phone, email, role) 
VALUES ('Admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Администратор', '8(000)000-00-00', 'admin@transit.ru', 'admin');

-----
-- 1. Обновить существующие пустые статусы
UPDATE requests SET status = 'Новая заявка' WHERE status IS NULL OR status = '';

-- 2. Добавить DEFAULT значение на будущее
ALTER TABLE requests MODIFY COLUMN status ENUM('Новая заявка','В пути','Поездка завершена') DEFAULT 'Новая заявка';