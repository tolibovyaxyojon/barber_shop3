<?php
/**
 * Yordamchi funksiyalar: Sessiya, Kuki, XSS himoyasi, Validatsiya va Avtorizatsiya
 * 2-shart: XSS hujumidan himoya (htmlspecialchars)
 * 3-shart: Server tomonidan validatsiya
 * 4-shart: Sessiya ($_SESSION) va Kuki ($_COOKIE) boshqaruvi
 * 5-shart: Admin avtorizatsiyasi
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2-shart: XSS hujumidan zararsizlantirish (HTML chiqarishda ishlatiladi)
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// 2-shart: Kiruvchi matnni tozalash (bo'sh joylar va xavfli teglarni olib tashlash)
function clean_input(?string $value): string {
    $value = trim((string)$value);
    $value = strip_tags($value);
    return $value;
}

// 3-shart: Telefon raqamini validatsiya qilish
function is_valid_phone(string $phone): bool {
    $digits = preg_replace('/\D/', '', $phone);
    return strlen($digits) >= 9 && strlen($digits) <= 12;
}

// 3-shart: Navbat formasini to'liq server validatsiyasidan o'tkazish
function validate_appointment(array $data): array {
    $errors = [];

    $name = clean_input($data['name'] ?? '');
    $phone = clean_input($data['phone'] ?? '');
    $branch = clean_input($data['branch'] ?? '');
    $date = clean_input($data['date'] ?? '');
    $time = clean_input($data['time'] ?? '');
    $service = clean_input($data['service'] ?? '');

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors[] = "Ism kamida 2 ta harfdan iborat bo'lishi kerak.";
    }
    if (!is_valid_phone($phone)) {
        $errors[] = "Telefon raqami noto'g'ri formatda. Masalan: +998 91 406 15 16";
    }
    if ($branch === '') {
        $errors[] = "Filialni tanlang.";
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $errors[] = "Kelish sanasi noto'g'ri.";
    } elseif ($date < date('Y-m-d')) {
        $errors[] = "O'tib ketgan sanaga navbat olib bo'lmaydi.";
    }
    if (!preg_match('/^\d{2}:\d{2}$/', $time) || $time < '09:00' || $time > '21:00') {
        $errors[] = "Kelish vaqti 09:00 dan 21:00 gacha bo'lishi kerak.";
    }
    if ($service === '') {
        $errors[] = "Xizmat turini tanlang.";
    }
    if (empty($data['oferta'])) {
        $errors[] = "Navbat olish uchun Ommaviy oferta shartlariga rozilik bildiring.";
    }

    return [
        'valid' => empty($errors),
        'errors' => $errors,
        'clean' => [
            'name' => $name,
            'phone' => $phone,
            'branch' => $branch,
            'date' => $date,
            'time' => $time,
            'service' => $service,
        ],
    ];
}

// 4-shart: Foydalanuvchi sessiyasini tekshirish
function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function current_user(): ?array {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id' => $_SESSION['user_id'],
        'full_name' => $_SESSION['full_name'] ?? '',
        'username' => $_SESSION['username'] ?? '',
        'phone' => $_SESSION['phone'] ?? '',
        'role' => $_SESSION['role'] ?? 'user',
    ];
}

// 5-shart: Admin huquqini tekshirish
function is_admin(): bool {
    return is_logged_in() && (($_SESSION['role'] ?? '') === 'admin');
}

// Bitta kirish nuqtasi: tizimga kirmagan foydalanuvchini kirish/ro'yxat oynasiga yo'naltirish
function require_login(): void {
    if (!is_logged_in()) {
        header('Location: auth.php');
        exit;
    }
}

// 4-shart: Foydalanuvchi kirganda Sessiya va Kuki o'rnatish
function login_user_session(array $user, bool $remember = false): void {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['phone'] = $user['phone'];
    $_SESSION['role'] = $user['role'];

    // Kuki (Cookie) orqali oxirgi kirgan foydalanuvchi loginini eslab qolish (7 kun)
    $expire = $remember ? time() + (7 * 24 * 3600) : time() + (24 * 3600);
    setcookie('barber_last_user', $user['username'], $expire, '/');
    setcookie('barber_user_name', $user['full_name'], $expire, '/');
}

// Status nomi va Bootstrap rangini qaytarish
function status_badge(string $status): string {
    $map = [
        'kutilmoqda' => ['Kutilmoqda', 'bg-warning text-dark'],
        'tasdiqlangan' => ['Tasdiqlangan', 'bg-info text-dark'],
        'bajarilgan' => ['Bajarilgan', 'bg-success'],
        'bekor_qilingan' => ['Bekor qilingan', 'bg-danger'],
    ];
    $info = $map[$status] ?? [$status, 'bg-secondary'];
    return '<span class="badge ' . $info[1] . '">' . e($info[0]) . '</span>';
}

// Narxni chiroyli formatlash
function format_price(int $price): string {
    return number_format($price, 0, '.', ',') . " so'm";
}
