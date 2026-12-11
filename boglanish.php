<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();

$pageTitle = "BarberShop - Bog'lanish va Navbatga yozilish";
$activePage = 'boglanish';

$user = current_user();
$selectedService = clean_input($_GET['service'] ?? '');
$formSuccess = '';
$formErrors = [];

// 1-shart (Formadan ma'lumot qabul qilish), 2-shart (XSS & SQL Injection himoya),
// 3-shart (Server validatsiya), 6-shart (Bazaga qo'shish)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_submit']) && $pdo) {
    $check = validate_appointment($_POST);

    if (!$check['valid']) {
        $formErrors = $check['errors'];
    } else {
        $c = $check['clean'];
        // Band vaqt emasligini tekshirish
        $dup = $pdo->prepare("SELECT id FROM appointments WHERE branch = ? AND visit_date = ? AND visit_time = ? AND status != 'bekor_qilingan'");
        $dup->execute([$c['branch'], $c['date'], $c['time']]);

        if ($dup->fetch()) {
            $formErrors[] = "Tanlangan sana va vaqt ({$c['time']}) ushbu filialda allaqachon band. Boshqa vaqt tanlang.";
        } else {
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
            $formSuccess = "Muvaffaqiyatli navbatga yozildingiz! Ma'lumotlaringiz bazaga saqlandi.";
        }
    }
}

// Bazadan xizmatlar ro'yxatini olish
$services = [];
$myAppointments = [];
if ($pdo) {
    $services = $pdo->query("SELECT name, price, duration_min FROM services ORDER BY id ASC")->fetchAll();
    if ($user) {
        $stmtMy = $pdo->prepare("SELECT * FROM appointments WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
        $stmtMy->execute([$user['id']]);
        $myAppointments = $stmtMy->fetchAll();
    }
}

require_once __DIR__ . '/includes/header.php';
?>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold text-warning text-uppercase">
                    <i class="bi bi-calendar2-check-fill me-2"></i>Onlayn Navbatga Yozilish
                </h2>
                <p class="text-secondary lead fs-6">Ma'lumotlar tekshiriladi (validatsiya), xavfsiz saqlanadi va band vaqtlar jonli ko'rsatiladi</p>
            </div>

            <div class="row g-4 justify-content-center">
                <!-- Navbatga yozilish formasi -->
                <div class="col-12 col-lg-7">
                    <div class="panel-box h-100">
                        <div class="panel-heading-custom d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-pencil-square me-2"></i>Navbat Formasi</span>
                            <span class="badge bg-dark text-warning">AJAX + PHP Bazaga saqlash</span>
                        </div>
                        <div class="p-4">
                            <?php if ($formSuccess): ?>
                                <div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i><?= e($formSuccess) ?></div>
                            <?php endif; ?>
                            <?php if (!empty($formErrors)): ?>
                                <div class="alert alert-danger">
                                    <ul class="mb-0 ps-3">
                                        <?php foreach ($formErrors as $err): ?>
                                            <li><?= e($err) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <!-- AJAX javobi uchun zona -->
                            <div id="bookingAjaxAlert"></div>

                            <form id="bookingForm" method="POST" action="boglanish.php" novalidate>
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label for="name" class="form-label fw-semibold"><i class="bi bi-person-fill text-warning me-1"></i>Ismingiz:</label>
                                        <input type="text" class="form-control form-control-dark" id="name" name="name"
                                               value="<?= e($_POST['name'] ?? ($user['full_name'] ?? '')) ?>"
                                               placeholder="Ismingizni kiriting" required minlength="2">
                                        <div class="invalid-feedback">Ism kamida 2 ta harf bo'lishi kerak.</div>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label for="phone" class="form-label fw-semibold"><i class="bi bi-telephone-fill text-warning me-1"></i>Telefon raqamingiz:</label>
                                        <input type="tel" class="form-control form-control-dark" id="phone" name="phone"
                                               value="<?= e($_POST['phone'] ?? ($user['phone'] ?? '')) ?>"
                                               placeholder="+998 91 406 15 16" required>
                                        <div class="invalid-feedback">Telefon raqami 9-12 ta raqamdan iborat bo'lishi kerak.</div>
                                    </div>

                                    <div class="col-12">
                                        <label for="branch" class="form-label fw-semibold"><i class="bi bi-building text-warning me-1"></i>Filialni tanlash:</label>
                                        <select class="form-select form-select-dark" id="branch" name="branch">
                                            <option value="Markaziy filial (Registon ko'chasi)">Markaziy filial (Registon ko'chasi)</option>
                                            <option value="Universitet filiali (Beruniy ko'chasi)">Universitet filiali (Beruniy ko'chasi)</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label for="date" class="form-label fw-semibold"><i class="bi bi-calendar-event text-warning me-1"></i>Kelish sanasi:</label>
                                        <input type="date" class="form-control form-control-dark" id="date" name="date"
                                               min="<?= date('Y-m-d') ?>" value="<?= e($_POST['date'] ?? date('Y-m-d')) ?>" required>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label for="time" class="form-label fw-semibold"><i class="bi bi-clock text-warning me-1"></i>Kelish vaqti (09:00 - 21:00):</label>
                                        <input type="time" class="form-control form-control-dark" id="time" name="time"
                                               min="09:00" max="21:00" value="<?= e($_POST['time'] ?? '11:00') ?>" required>
                                    </div>

                                    <!-- 11-shart (AJAX): Tanlangan sana va filialdagi band vaqtlarni fon rejimida tekshirish -->
                                    <div class="col-12">
                                        <div id="busySlotsBox" class="small text-info bg-dark border border-secondary rounded p-2">
                                            <i class="bi bi-clock-history me-1"></i>Sana va filial tanlanganda band vaqtlar avtomatik tekshiriladi...
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label for="service" class="form-label fw-semibold"><i class="bi bi-scissors text-warning me-1"></i>Xizmat turini tanlang:</label>
                                        <select class="form-select form-select-dark" id="service" name="service" required>
                                            <option value="">Xizmat turini tanlang...</option>
                                            <?php foreach ($services as $srv): ?>
                                                <option value="<?= e($srv['name']) ?>" <?= $selectedService === $srv['name'] ? 'selected' : '' ?>>
                                                    <?= e($srv['name']) ?> — <?= e(format_price((int)$srv['price'])) ?> (<?= (int)$srv['duration_min'] ?> daq)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="bookingOferta" name="oferta" value="1" required>
                                            <label class="form-check-label small text-secondary" for="bookingOferta">
                                                Men <a href="#" class="text-warning text-decoration-underline" data-bs-toggle="modal" data-bs-target="#ofertaModal">Ommaviy oferta shartlari</a> bilan tanishdim va roziman.
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-12 mt-3">
                                        <button type="submit" name="book_submit" class="btn btn-gold w-100 py-2 fs-5 text-uppercase shadow">
                                            <i class="bi bi-send-check-fill me-2"></i>Navbatni Band Qilish
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Manzil va Aloqa -->
                <div class="col-12 col-lg-5">
                    <div class="panel-box h-100">
                        <div class="panel-heading-custom">
                            <i class="bi bi-geo-alt-fill me-2"></i>Bizning Manzil va Aloqa
                        </div>
                        <div class="p-4">
                            <ul class="list-group list-group-flush mb-4">
                                <li class="list-group-item bg-transparent text-light border-secondary py-3">
                                    <i class="bi bi-pin-map-fill text-warning me-2"></i>
                                    <strong>Manzil:</strong> Urgut tumani, Algar mahallasi, Shukrona ko'chasi, 282-uy.
                                </li>
                                <li class="list-group-item bg-transparent text-light border-secondary py-3">
                                    <i class="bi bi-clock-fill text-warning me-2"></i>
                                    <strong>Ish vaqti:</strong> 09:00 – 23:00 (Juma — dam olish kuni).
                                </li>
                                <li class="list-group-item bg-transparent text-light border-secondary py-3">
                                    <i class="bi bi-telephone-inbound-fill text-warning me-2"></i>
                                    <strong>Telefon:</strong> <a href="tel:+998914061516" class="text-warning text-decoration-none">+998 (91) 406-15-16</a>
                                </li>
                                <li class="list-group-item bg-transparent text-light border-secondary py-3">
                                    <i class="bi bi-envelope-at-fill text-warning me-2"></i>
                                    <strong>Email:</strong> <a href="mailto:yahyo0272@gmail.com" class="text-warning text-decoration-none">yahyo0272@gmail.com</a>
                                </li>
                            </ul>

                            <?php if ($user): ?>
                                <h6 class="text-warning mb-2"><i class="bi bi-clock-history me-1"></i>Sizning oxirgi navbatlaringiz:</h6>
                                <?php if (empty($myAppointments)): ?>
                                    <p class="small text-secondary">Hozircha navbatlaringiz yo'q.</p>
                                <?php else: ?>
                                    <div class="list-group list-group-flush small">
                                        <?php foreach ($myAppointments as $ap): ?>
                                            <div class="list-group-item bg-dark text-light border-secondary px-2 py-2 d-flex justify-content-between align-items-center">
                                                <div>
                                                    <div class="fw-semibold text-warning"><?= e($ap['service_name']) ?></div>
                                                    <div class="text-secondary"><?= e($ap['visit_date']) ?> • <?= e($ap['visit_time']) ?></div>
                                                </div>
                                                <?= status_badge($ap['status']) ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="alert alert-secondary bg-dark text-light border-secondary small mb-0">
                                    <i class="bi bi-info-circle text-warning me-1"></i>
                                    Navbatlaringiz tarixini kuzatish uchun <a href="auth.php" class="text-warning fw-bold">tizimga kiring</a>.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
