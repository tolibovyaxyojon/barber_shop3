<?php
/**
 * 11-shart: AJAX texnologiyasi asosidagi asinxron amallar (7 ta asinxron jarayon)
 * Barcha so'rovlar JSON formatida qaytadi va SQL Injection / XSS dan himoyalangan.
 */
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

if (!$pdo) {
    echo json_encode(['ok' => false, 'message' => "Ma'lumotlar bazasiga ulanib bo'lmadi."]);
    exit;
}

$action = $_REQUEST['action'] ?? '';

switch ($action) {
    // 1-AJAX: Ro'yxatdan o'tishda login band yoki bo'shligini tekshirish
    case 'check_username':
        $username = clean_input($_GET['username'] ?? '');
        if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
            echo json_encode(['ok' => true, 'available' => false, 'message' => 'Kamida 3 ta lotin harfi yoki raqam kiriting.']);
            exit;
        }
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $exists = (bool)$stmt->fetch();
        echo json_encode([
            'ok' => true,
            'available' => !$exists,
            'message' => $exists ? 'Bu login allaqachon band!' : 'Bu login bo\'sh, foydalanishingiz mumkin.',
        ]);
        break;

    // 2-AJAX: Tanlangan sana va filial bo'yicha band vaqtlarni olish
    case 'check_slots':
        $branch = clean_input($_GET['branch'] ?? '');
        $date = clean_input($_GET['date'] ?? '');
        if ($branch === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            echo json_encode(['ok' => false, 'slots' => []]);
            exit;
        }
        $stmt = $pdo->prepare("SELECT visit_time FROM appointments WHERE branch = ? AND visit_date = ? AND status != 'bekor_qilingan' ORDER BY visit_time ASC");
        $stmt->execute([$branch, $date]);
        $slots = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo json_encode(['ok' => true, 'slots' => $slots]);
        break;

    // 3-AJAX: Navbatga yozilish formasini sahifani yangilamasdan bazaga saqlash
    case 'book_appointment':
        $check = validate_appointment($_POST);
        if (!$check['valid']) {
            echo json_encode(['ok' => false, 'errors' => $check['errors']]);
            exit;
        }
        $c = $check['clean'];
        $dup = $pdo->prepare("SELECT id FROM appointments WHERE branch = ? AND visit_date = ? AND visit_time = ? AND status != 'bekor_qilingan'");
        $dup->execute([$c['branch'], $c['date'], $c['time']]);
        if ($dup->fetch()) {
            echo json_encode(['ok' => false, 'errors' => ["Tanlangan vaqt ({$c['time']}) allaqachon band. Boshqa vaqt tanlang."]]);
            exit;
        }
        $user = current_user();
        $ins = $pdo->prepare("INSERT INTO appointments (user_id, client_name, phone, branch, service_name, visit_date, visit_time, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'kutilmoqda')");
        $ins->execute([
            $user ? $user['id'] : null,
            $c['name'],
            $c['phone'],
            $c['branch'],
            $c['service'],
            $c['date'],
            $c['time'],
        ]);
        echo json_encode([
            'ok' => true,
            'message' => "Tabriklaymiz, {$c['name']}! {$c['date']} soat {$c['time']} ga navbatingiz bazaga saqlandi.",
        ]);
        break;

    // 4-AJAX: Narxlar jadvalida real vaqtda qidirish va saralash
    case 'search_services':
        $q = clean_input($_GET['q'] ?? '');
        $sort = $_GET['sort'] ?? 'id_asc';
        $orderMap = [
            'id_asc' => 'id ASC',
            'price_asc' => 'price ASC',
            'price_desc' => 'price DESC',
            'duration_asc' => 'duration_min ASC',
        ];
        $orderSql = $orderMap[$sort] ?? 'id ASC';

        if ($q !== '') {
            $stmt = $pdo->prepare("SELECT id, name, duration_min, price FROM services WHERE name LIKE ? OR description LIKE ? ORDER BY {$orderSql}");
            $like = '%' . $q . '%';
            $stmt->execute([$like, $like]);
            $rows = $stmt->fetchAll();
        } else {
            $rows = $pdo->query("SELECT id, name, duration_min, price FROM services ORDER BY {$orderSql}")->fetchAll();
        }
        echo json_encode(['ok' => true, 'services' => $rows]);
        break;

    // 5-AJAX: Xizmatga "Like" (yoqtirish) bosish
    case 'like_service':
        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['ok' => false, 'message' => "Noto'g'ri ID."]);
            exit;
        }
        $upd = $pdo->prepare("UPDATE services SET likes_count = likes_count + 1 WHERE id = ?");
        $upd->execute([$id]);
        $cnt = $pdo->prepare("SELECT likes_count FROM services WHERE id = ?");
        $cnt->execute([$id]);
        echo json_encode(['ok' => true, 'likes' => (int)$cnt->fetchColumn()]);
        break;

    // 6-AJAX: Mijoz fikrini bazaga qo'shish
    case 'add_review':
        $author = clean_input($_POST['author_name'] ?? '');
        $rating = (int)($_POST['rating'] ?? 5);
        $comment = clean_input($_POST['comment'] ?? '');

        if (mb_strlen($author) < 2) {
            echo json_encode(['ok' => false, 'message' => "Ism kamida 2 ta harf bo'lishi kerak."]);
            exit;
        }
        if ($rating < 1 || $rating > 5) {
            $rating = 5;
        }
        if (mb_strlen($comment) < 4) {
            echo json_encode(['ok' => false, 'message' => "Fikringiz kamida 4 ta belgidan iborat bo'lsin."]);
            exit;
        }

        $ins = $pdo->prepare("INSERT INTO reviews (author_name, rating, comment) VALUES (?, ?, ?)");
        $ins->execute([$author, $rating, $comment]);

        echo json_encode([
            'ok' => true,
            'message' => 'Fikringiz uchun rahmat!',
            'review' => [
                'author_name' => $author,
                'rating' => $rating,
                'comment' => $comment,
                'date' => date('d.m.Y'),
            ],
        ]);
        break;

    // 7-AJAX (Admin): Navbat holatini sahifani yangilamasdan o'zgartirish
    case 'update_status':
        if (!is_admin()) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'Ruxsat berilmagan!']);
            exit;
        }
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $allowed = ['kutilmoqda', 'tasdiqlangan', 'bajarilgan', 'bekor_qilingan'];
        if ($id <= 0 || !in_array($status, $allowed, true)) {
            echo json_encode(['ok' => false, 'message' => "Noto'g'ri ma'lumot."]);
            exit;
        }
        $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        echo json_encode(['ok' => true, 'message' => 'Holat yangilandi!']);
        break;

    default:
        echo json_encode(['ok' => false, 'message' => "Noma'lum so'rov turi."]);
        break;
}
