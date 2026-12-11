<?php
/**
 * Ma'lumotlar bazasi bilan ulanish (PDO - SQL Injection himoyasi bilan)
 * - Lokal Docker / XAMPP da: MySQL (pdo_mysql)
 * - Render.com bepul hostingda: avtomatik SQLite (pdo_sqlite)
 */

$pdo = null;
$db_error = '';
$useSqlite = (getenv('RENDER') !== false || getenv('DB_DRIVER') === 'sqlite');

try {
    if ($useSqlite) {
        $sqlitePath = getenv('SQLITE_PATH') ?: '/tmp/barbershop.sqlite';
        $pdo = new PDO(
            "sqlite:{$sqlitePath}",
            null,
            null,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
        $pdo->exec("PRAGMA foreign_keys = ON;");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                full_name TEXT NOT NULL,
                username TEXT NOT NULL UNIQUE,
                phone TEXT NOT NULL,
                password_hash TEXT NOT NULL,
                role TEXT NOT NULL DEFAULT 'user',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS services (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                category TEXT NOT NULL DEFAULT 'soch',
                duration_min INTEGER NOT NULL DEFAULT 30,
                price INTEGER NOT NULL DEFAULT 50000,
                description TEXT NOT NULL,
                image TEXT NOT NULL DEFAULT 'zamonaviy.png',
                badge_text TEXT NOT NULL DEFAULT 'Top xizmat',
                likes_count INTEGER NOT NULL DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );

            CREATE TABLE IF NOT EXISTS appointments (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                user_id INTEGER NULL,
                client_name TEXT NOT NULL,
                phone TEXT NOT NULL,
                branch TEXT NOT NULL,
                service_name TEXT NOT NULL,
                visit_date TEXT NOT NULL,
                visit_time TEXT NOT NULL,
                status TEXT NOT NULL DEFAULT 'kutilmoqda',
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
            );

            CREATE TABLE IF NOT EXISTS reviews (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                author_name TEXT NOT NULL,
                rating INTEGER NOT NULL DEFAULT 5,
                comment TEXT NOT NULL,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            );
        ");
    } else {
        $db_host = getenv('DB_HOST') ?: '127.0.0.1';
        $db_name = getenv('DB_NAME') ?: 'barbershop_db';
        $db_user = getenv('DB_USER') ?: 'root';
        $db_pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';

        $serverPdo = new PDO(
            "mysql:host={$db_host};charset=utf8mb4",
            $db_user,
            $db_pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
        $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        $pdo = new PDO(
            "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
            $db_user,
            $db_pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                full_name VARCHAR(100) NOT NULL,
                username VARCHAR(50) NOT NULL UNIQUE,
                phone VARCHAR(30) NOT NULL,
                password_hash VARCHAR(255) NOT NULL,
                role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB;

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

            CREATE TABLE IF NOT EXISTS reviews (
                id INT AUTO_INCREMENT PRIMARY KEY,
                author_name VARCHAR(100) NOT NULL,
                rating TINYINT NOT NULL DEFAULT 5,
                comment TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB;
        ");
    }

    // Boshlang'ich Admin hisobini qo'shish (agar bo'lmasa)
    $adminCheck = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $adminCheck->execute(['admin']);
    if (!$adminCheck->fetch()) {
        $insUser = $pdo->prepare("INSERT INTO users (full_name, username, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)");
        $insUser->execute(['Bosh Administrator', 'admin', '+998 91 406 15 16', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
    }

    // Boshlang'ich xizmatlar bo'sh bo'lsa to'ldirish
    if ((int)$pdo->query("SELECT COUNT(*) FROM services")->fetchColumn() === 0) {
        $insSrv = $pdo->prepare("INSERT INTO services (name, category, duration_min, price, description, image, badge_text, likes_count) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $defaults = [
            ['Klassik soch olish', 'soch', 30, 50000, 'Zamonaviy va klassik uslubdagi professional soch turmaklari. Bosh yuvish va ukladka xizmat ichiga kiradi.', 'zamonaviy.png', 'Top xizmat', 14],
            ['Soqol olish va shakllantirish', 'soqol', 20, 30000, 'Ustara va trimmer yordamida mukammal va toza parvarish. Issiq sochiq (Hot Towel) va maxsus yog\'lar bilan.', 'soqol.png', 'Premium', 9],
            ['Bolalar sartaroshi', 'bolalar', 25, 40000, 'Kichkintoylar uchun qulay, tezkor va xavfsiz xizmat. Zamonaviy chizmalar (Hair Tattoo) va zamonaviy turmaklar.', 'bolalar.png', '5-12 yosh', 11],
            ['Soch va soqolni bo\'yash', 'soch', 45, 80000, 'Tabiiy ko\'rinish beruvchi sifatli bo\'yoqlar yordamida soch va soqol rangini yangilash.', 'ish_2.png', 'Stil', 6],
            ['VIP Kompleks (Soch + Soqol + Yuz parvarishi)', 'vip', 60, 120000, 'Model soch turmagi, soqol tekislash, qora niqob (Black Mask), massaj va bepul qahva.', 'ish_1.png', 'VIP Paket', 19],
        ];
        foreach ($defaults as $srv) {
            $insSrv->execute($srv);
        }
    }

    // Boshlang'ich namuna navbatlar va fikrlar
    if ((int)$pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn() === 0) {
        $insApp = $pdo->prepare("INSERT INTO appointments (client_name, phone, branch, service_name, visit_date, visit_time, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $insApp->execute(['Sardor Karimov', '+998 91 555 11 22', "Markaziy filial (Registon ko'chasi)", 'Klassik soch olish', $today, '10:30', 'tasdiqlangan']);
        $insApp->execute(['Jasur Toshmatov', '+998 90 123 45 67', "Universitet filiali (Beruniy ko'chasi)", 'VIP Kompleks (Soch + Soqol + Yuz parvarishi)', $today, '14:00', 'kutilmoqda']);
        $insApp->execute(['Dilshod Rahimov', '+998 93 777 88 99', "Markaziy filial (Registon ko'chasi)", 'Soqol olish va shakllantirish', $tomorrow, '16:00', 'kutilmoqda']);
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn() === 0) {
        $insRev = $pdo->prepare("INSERT INTO reviews (author_name, rating, comment) VALUES (?, ?, ?)");
        $insRev->execute(['Azizbek M.', 5, 'Ustalar juda malakali, salon toza va shinam. Onlayn navbat olish juda qulay ekan!']);
        $insRev->execute(['Shoxrux T.', 5, "VIP kompleks xizmatidan foydalandim, natija a'lo darajada. Hammaga tavsiya qilaman."]);
    }
} catch (PDOException $e) {
    $db_error = "Ma'lumotlar bazasiga ulanishda xatolik: " . $e->getMessage();
}
