CREATE DATABASE IF NOT EXISTS lombard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lombard;
CREATE TABLE IF NOT EXISTS users(
 id INT AUTO_INCREMENT PRIMARY KEY,surname VARCHAR(100) NOT NULL,name VARCHAR(100) NOT NULL,
 patronymic VARCHAR(100),email VARCHAR(190) UNIQUE NOT NULL,password VARCHAR(255) NOT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS products(
 id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(255) NOT NULL,short_description TEXT NOT NULL,
 description TEXT NOT NULL,price DECIMAL(12,2) NOT NULL,image VARCHAR(500),category VARCHAR(100) NOT NULL,
 quantity INT NOT NULL DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS reviews(
 id INT AUTO_INCREMENT PRIMARY KEY,product_id INT NOT NULL,user_id INT NOT NULL,rating TINYINT NOT NULL,
 text TEXT NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(product_id) REFERENCES products(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
INSERT INTO products(name,short_description,description,price,image,category,quantity) VALUES
('Золотое кольцо','Классическое золотое кольцо','Золотое кольцо с аккуратным дизайном. Подробное описание товара для каталога.',18500,'/lombard/assets/images/products/placeholder.svg','Ювелирные изделия',1),
('Ноутбук','Ноутбук для работы и учёбы','Рабочий ноутбук в хорошем состоянии. Подходит для офисных задач и обучения.',42000,'/lombard/assets/images/products/placeholder.svg','Электроника',1),
('Смартфон','Современный смартфон','Смартфон с большим экраном и хорошей камерой.',28000,'/lombard/assets/images/products/placeholder.svg','Телефоны',1),
('Часы','Наручные часы','Классические наручные часы.',12500,'/lombard/assets/images/products/placeholder.svg','Аксессуары',1),
('Фотоаппарат','Цифровая камера','Компактный цифровой фотоаппарат.',31500,'/lombard/assets/images/products/placeholder.svg','Фото',1),
('Игровая приставка','Игровая консоль','Консоль для домашних развлечений.',36000,'/lombard/assets/images/products/placeholder.svg','Игры',1);
-- После импорта создай администратора через регистрацию, затем выполни:
-- UPDATE users SET role='admin' WHERE email='ВАШ_EMAIL';
