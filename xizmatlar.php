<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();

$pageTitle = 'BarberShop - Xizmatlar';
$activePage = 'xizmatlar';

// 7-shart: Bazadan xizmatlarni olish
$services = [];
if ($pdo) {
    $services = $pdo->query("SELECT * FROM services ORDER BY id ASC")->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>

    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 text-center text-md-start gap-3">
                <div>
                    <h2 class="display-6 fw-bold text-warning text-uppercase mb-1">
                        <i class="bi bi-scissors me-2"></i>Bizning xizmatlarimiz
                    </h2>
                    <p class="text-secondary lead fs-6 mb-0">Barcha xizmatlar ma'lumotlar bazasidan yuklanadi</p>
                </div>

                <!-- 10-shart (Interaktivlik): Kategoriya bo'yicha tezkor JS filtr tugmalari -->
                <div class="btn-group flex-wrap" role="group" id="categoryFilterGroup">
                    <button type="button" class="btn btn-gold btn-sm filter-btn active" data-category="all">Barchasi</button>
                    <button type="button" class="btn btn-outline-gold btn-sm filter-btn" data-category="soch">Soch</button>
                    <button type="button" class="btn btn-outline-gold btn-sm filter-btn" data-category="soqol">Soqol</button>
                    <button type="button" class="btn btn-outline-gold btn-sm filter-btn" data-category="bolalar">Bolalar</button>
                    <button type="button" class="btn btn-outline-gold btn-sm filter-btn" data-category="vip">VIP</button>
                </div>
            </div>

            <div class="row g-4" id="servicesGrid">
                <?php foreach ($services as $srv): ?>
                    <div class="col-12 col-md-6 col-lg-4 service-card-item" data-category="<?= e($srv['category']) ?>">
                        <div class="card custom-card h-100 text-light">
                            <div class="panel-heading-custom d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-scissors me-2"></i><?= e($srv['name']) ?></span>
                                <span class="badge bg-dark text-warning"><?= e($srv['badge_text']) ?></span>
                            </div>
                            <img src="<?= e($srv['image']) ?>" class="card-img-top img-fluid" alt="<?= e($srv['name']) ?>">
                            <div class="card-body d-flex flex-column">
                                <p class="card-text text-secondary flex-grow-1"><?= e($srv['description']) ?></p>
                                <ul class="list-group list-group-flush mb-3 rounded overflow-hidden">
                                    <li class="list-group-item bg-dark text-light border-secondary small">
                                        <i class="bi bi-clock text-warning me-2"></i>Vaqt: <?= (int)$srv['duration_min'] ?> daqiqa
                                    </li>
                                    <li class="list-group-item bg-dark text-success fw-bold border-secondary small">
                                        <i class="bi bi-cash-stack text-warning me-2"></i>Narxi: <?= e(format_price((int)$srv['price'])) ?>
                                    </li>
                                </ul>
                                <div class="d-flex justify-content-between align-items-center mt-auto gap-2">
                                    <a href="boglanish.php?service=<?= urlencode($srv['name']) ?>" class="btn btn-gold btn-sm px-3">
                                        <i class="bi bi-calendar-plus me-1"></i>Yozilish
                                    </a>
                                    <!-- 11-shart (AJAX): Sahifani yangilamasdan xizmatga Like bosish -->
                                    <button type="button" class="btn btn-outline-danger btn-sm like-service-btn" data-id="<?= (int)$srv['id'] ?>">
                                        <i class="bi bi-heart-fill me-1"></i><span class="like-count"><?= (int)$srv['likes_count'] ?></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
