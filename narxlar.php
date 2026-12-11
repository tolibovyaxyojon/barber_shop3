<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();

$pageTitle = 'BarberShop - Narxlar';
$activePage = 'narxlar';

// 7-shart: Ma'lumotlar bazasidan turli so'rovlar (qidirish va saralash) bilan chiqarish
$search = clean_input($_GET['q'] ?? '');
$sort = $_GET['sort'] ?? 'id_asc';

$orderByMap = [
    'id_asc' => 'id ASC',
    'price_asc' => 'price ASC',
    'price_desc' => 'price DESC',
    'duration_asc' => 'duration_min ASC',
];
$orderSql = $orderByMap[$sort] ?? 'id ASC';

$services = [];
if ($pdo) {
    if ($search !== '') {
        // 2-shart: Prepared statement orqali SQL Injection dan himoyalangan qidiruv
        $stmt = $pdo->prepare("SELECT * FROM services WHERE name LIKE ? OR description LIKE ? ORDER BY {$orderSql}");
        $like = '%' . $search . '%';
        $stmt->execute([$like, $like]);
        $services = $stmt->fetchAll();
    } else {
        $services = $pdo->query("SELECT * FROM services ORDER BY {$orderSql}")->fetchAll();
    }
}

require_once __DIR__ . '/includes/header.php';
?>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold text-warning text-uppercase">
                    <i class="bi bi-tags-fill me-2"></i>Xizmatlar narxi va Kalkulyator
                </h2>
                <p class="text-secondary lead fs-6">Xizmatlarni qidiring, saralang va umumiy narxni jonli hisoblang</p>
            </div>

            <div class="row g-4 align-items-start">
                <!-- Preyskurant jadvali (7-shart: SQL qidiruv/saralash + 11-shart: AJAX live search) -->
                <div class="col-12 col-lg-8">
                    <div class="panel-box p-3 p-md-4">
                        <form method="GET" action="narxlar.php" class="row g-2 mb-3 align-items-center">
                            <div class="col-12 col-md-6">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-dark border-secondary text-warning"><i class="bi bi-search"></i></span>
                                    <input type="text" id="ajaxServiceSearch" name="q" value="<?= e($search) ?>" class="form-control form-control-dark" placeholder="Xizmat nomini qidiring (AJAX)...">
                                </div>
                            </div>
                            <div class="col-8 col-md-4">
                                <select id="ajaxServiceSort" name="sort" class="form-select form-select-sm form-select-dark">
                                    <option value="id_asc" <?= $sort === 'id_asc' ? 'selected' : '' ?>>Standart tartib</option>
                                    <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Narx: Arzondan qimmatga</option>
                                    <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Narx: Qimmatdan arzonga</option>
                                    <option value="duration_asc" <?= $sort === 'duration_asc' ? 'selected' : '' ?>>Vaqt: Qisqadan uzunga</option>
                                </select>
                            </div>
                            <div class="col-4 col-md-2">
                                <button type="submit" class="btn btn-gold btn-sm w-100">Izlash</button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-hover table-bordered align-middle mb-0 border-secondary">
                                <thead class="table-warning text-dark text-uppercase">
                                    <tr>
                                        <th>Tanlash</th>
                                        <th>Xizmat nomi</th>
                                        <th>Davomiyligi</th>
                                        <th>Narxi</th>
                                    </tr>
                                </thead>
                                <tbody id="pricesTableBody">
                                    <?php if (empty($services)): ?>
                                        <tr><td colspan="4" class="text-center text-secondary py-4">Hech qanday xizmat topilmadi.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($services as $srv): ?>
                                            <tr>
                                                <td class="text-center">
                                                    <input type="checkbox" class="form-check-input calc-checkbox"
                                                           data-name="<?= e($srv['name']) ?>"
                                                           data-price="<?= (int)$srv['price'] ?>"
                                                           data-duration="<?= (int)$srv['duration_min'] ?>">
                                                </td>
                                                <td class="fw-semibold text-info"><?= e($srv['name']) ?></td>
                                                <td><span class="badge bg-secondary"><?= (int)$srv['duration_min'] ?> daqiqa</span></td>
                                                <td class="fw-bold text-warning"><?= e(format_price((int)$srv['price'])) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 d-flex flex-wrap gap-3 justify-content-between align-items-center">
                            <a href="narxlar.pdf" target="_blank" class="btn btn-outline-gold rounded-pill px-4 btn-sm">
                                <i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>To'liq katalog (PDF)
                            </a>
                            <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="popover" data-bs-placement="top" data-bs-title="To'lov turlari" data-bs-content="Naqd pul, Uzcard, Humo, Click va Payme orqali to'lash mumkin.">
                                <i class="bi bi-credit-card-2-front me-1"></i>To'lov usullari
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 10-shart (Interaktivlik): Jonli Narx va Vaqt Kalkulyatori -->
                <div class="col-12 col-lg-4">
                    <div class="panel-box h-100">
                        <div class="panel-heading-custom">
                            <i class="bi bi-calculator-fill me-2"></i>Xizmat Kalkulyatori (JS)
                        </div>
                        <div class="p-4">
                            <p class="small text-secondary">Jadvaldan kerakli xizmatlarni belgilang — jami summa va vaqt avtomatik hisoblanadi:</p>
                            <ul id="calcSelectedList" class="list-group list-group-flush mb-3">
                                <li class="list-group-item bg-transparent text-secondary border-secondary small">Hali xizmat tanlanmagan</li>
                            </ul>
                            <div class="d-flex justify-content-between border-top border-secondary pt-3 mb-2">
                                <span>Jami vaqt:</span>
                                <strong class="text-info" id="calcTotalTime">0 daqiqa</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Jami summa:</span>
                                <strong class="text-warning fs-5" id="calcTotalPrice">0 so'm</strong>
                            </div>
                            <div class="d-grid gap-2">
                                <a href="boglanish.php" class="btn btn-gold"><i class="bi bi-calendar2-check me-1"></i>Navbatga yozilish</a>
                                <button type="button" id="calcResetBtn" class="btn btn-outline-secondary btn-sm">Tozalash</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
