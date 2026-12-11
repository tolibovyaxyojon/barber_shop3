-- ==========================================================
-- BarberShop Veb Tizimi - Ma'lumotlar bazasi (MySQL / MariaDB)
-- phpMyAdmin orqali import qilish uchun tayyor skript
-- ==========================================================

CREATE DATABASE IF NOT EXISTS barbershop_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE barbershop_db;

-- 1. Foydalanuvchilar jadvali (4-shart va 5-shart: Ro'yxatdan o'tish, Login, Admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Xizmatlar jadvali (6, 7, 8, 9-shartlar: CRUD va qidiruv)
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(50) NOT NULL DEFAULT 'soch',
    duration_min INT NOT NULL DEFAULT 30,
    price INT NOT NULL DEFAULT 50000,
    description TEXT NOT NULL,
    image VARCHAR(100) NOT NULL DEFAULT 'zamonaviy.png',
    badge_text VARCHAR(40) NOT NULL DEFAULT 'Top xizmat',
    likes_count INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Navbatlar (Bronlar) jadvali (1, 2, 3, 6, 7, 8, 9, 11-shartlar)
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    client_name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    branch VARCHAR(120) NOT NULL,
    service_name VARCHAR(120) NOT NULL,
    visit_date DATE NOT NULL,
    visit_time VARCHAR(10) NOT NULL,
    status ENUM('kutilmoqda', 'tasdiqlangan', 'bajarilgan', 'bekor_qilingan') NOT NULL DEFAULT 'kutilmoqda',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_appointments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. Mijozlar fikrlari jadvali (AJAX orqali fikr qo'shish - 11-shart)
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    author_name VARCHAR(100) NOT NULL,
    rating TINYINT NOT NULL DEFAULT 5,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Boshlang'ich xizmatlar
INSERT INTO services (name, category, duration_min, price, description, image, badge_text, likes_count) VALUES
('Klassik soch olish', 'soch', 30, 50000, 'Zamonaviy va klassik uslubdagi professional soch turmaklari. Bosh yuvish va ukladka xizmat ichiga kiradi.', 'zamonaviy.png', 'Top xizmat', 14),
('Soqol olish va shakllantirish', 'soqol', 20, 30000, 'Ustara va trimmer yordamida mukammal va toza parvarish. Issiq sochiq (Hot Towel) va maxsus yog''lar bilan.', 'soqol.png', 'Premium', 9),
('Bolalar sartaroshi', 'bolalar', 25, 40000, 'Kichkintoylar uchun qulay, tezkor va xavfsiz xizmat. Zamonaviy chizmalar (Hair Tattoo) va zamonaviy turmaklar.', 'bolalar.png', '5-12 yosh', 11),
('Soch va soqolni bo''yash', 'soch', 45, 80000, 'Tabiiy ko''rinish beruvchi sifatli bo''yoqlar yordamida soch va soqol rangini yangilash.', 'ish_2.png', 'Stil', 6),
('VIP Kompleks (Soch + Soqol + Yuz parvarishi)', 'vip', 60, 120000, 'Model soch turmagi, soqol tekislash, qora niqob (Black Mask), massaj va bepul qahva.', 'ish_1.png', 'VIP Paket', 19);

-- Boshlang'ich namuna navbatlar
INSERT INTO appointments (client_name, phone, branch, service_name, visit_date, visit_time, status) VALUES
('Sardor Karimov', '+998 91 555 11 22', 'Markaziy filial (Registon ko''chasi)', 'Klassik soch olish', CURDATE(), '10:30', 'tasdiqlangan'),
('Jasur Toshmatov', '+998 90 123 45 67', 'Universitet filiali (Beruniy ko''chasi)', 'VIP Kompleks (Soch + Soqol + Yuz parvarishi)', CURDATE(), '14:00', 'kutilmoqda'),
('Dilshod Rahimov', '+998 93 777 88 99', 'Markaziy filial (Registon ko''chasi)', 'Soqol olish va shakllantirish', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '16:00', 'kutilmoqda');

-- Boshlang'ich mijoz fikrlari
INSERT INTO reviews (author_name, rating, comment) VALUES
('Azizbek M.', 5, 'Ustalar juda malakali, salon toza va shinam. Onlayn navbat olish juda qulay ekan!'),
('Shoxrux T.', 5, 'VIP kompleks xizmatidan foydalandim, natija a''lo darajada. Hammaga tavsiya qilaman.');
