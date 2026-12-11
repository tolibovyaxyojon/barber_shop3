<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();

$pageTitle = 'BarberShop - Bosh sahifa';
$activePage = 'index';

// 7-shart: Bazadan oxirgi mijoz fikrlari va statistikani olish
$reviews = [];
$stats = ['services' => 5, 'appointments' => 0, 'reviews' => 0];
if ($pdo) {
    $reviews = $pdo->query("SELECT * FROM reviews ORDER BY created_at DESC LIMIT 6")->fetchAll();
    $stats['services'] = (int)$pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
    $stats['appointments'] = (int)$pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
    $stats['reviews'] = (int)$pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
}

require_once __DIR__ . '/includes/header.php';
?>

    <!-- Hero qismi (Orqa fon karuseli bilan) -->
    <section class="hero">
        <div id="heroBgCarousel" class="carousel slide carousel-fade hero-bg-carousel" data-bs-ride="carousel" data-bs-pause="false">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroBgCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="1-fon rasmi"></button>
                <button type="button" data-bs-target="#heroBgCarousel" data-bs-slide-to="1" aria-label="2-fon rasmi"></button>
                <button type="button" data-bs-target="#heroBgCarousel" data-bs-slide-to="2" aria-label="3-fon rasmi"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active" data-bs-interval="3000">
                    <div class="hero-bg-slide" style="background-image: url('zamonaviy.png');"></div>
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <div class="hero-bg-slide" style="background-image: url('soqol.png');"></div>
                </div>
                <div class="carousel-item" data-bs-interval="3000">
                    <div class="hero-bg-slide" style="background-image: url('bolalar.png');"></div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroBgCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Oldingi</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroBgCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Keyingi</span>
            </button>
        </div>

        <div class="container hero-content">
            <?php if ($user): ?>
                <div class="mb-2">
                    <span class="badge bg-dark border border-warning text-warning px-3 py-2">
                        <i class="bi bi-person-check me-1"></i>Xush kelibsiz, <?= e($user['full_name']) ?>!
                    </span>
                </div>
            <?php endif; ?>
            <span class="badge bg-warning text-dark px-3 py-2 mb-3 fs-6 rounded-pill shadow-sm">
                <i class="bi bi-award-fill me-1"></i>Premium Sartaroshxona
            </span>
            <h1 class="display-4 fw-bold text-warning mb-3 text-uppercase">Mukammal ko'rinish shu yerdan boshlanadi</h1>
            <p class="lead text-light mb-4 fs-5">
                Eng zamonaviy uslubdagi soch turmaklari, ideal soqol parvarishi va onlayn navbat olish tizimi.
            </p>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="boglanish.php" class="btn btn-gold btn-lg px-4 shadow">
                    <i class="bi bi-calendar2-check-fill me-2"></i>Onlayn navbat olish
                </a>
                <a href="xizmatlar.php" class="btn btn-outline-light btn-lg px-4">
                    <i class="bi bi-scissors me-2"></i>Xizmatlarni ko'rish
                </a>
            </div>
        </div>
    </section>

    <!-- Dinamik statistika (Bazadan olingan ma'lumotlar) -->
    <section class="py-4 border-bottom border-secondary">
        <div class="container">
            <div class="row text-center g-3">
                <div class="col-4">
                    <h3 class="fw-bold text-warning mb-0"><?= $stats['services'] ?>+</h3>
                    <small class="text-secondary">Xizmat turlari</small>
                </div>
                <div class="col-4">
                    <h3 class="fw-bold text-warning mb-0"><?= $stats['appointments'] ?>+</h3>
                    <small class="text-secondary">Onlayn navbatlar</small>
                </div>
                <div class="col-4">
                    <h3 class="fw-bold text-warning mb-0" id="reviewCountStat"><?= $stats['reviews'] ?>+</h3>
                    <small class="text-secondary">Mijoz fikrlari</small>
                </div>
            </div>
        </div>
    </section>

    <!-- Afzalliklar -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-warning text-uppercase">Nega aynan bizni tanlashadi?</h2>
                <p class="text-secondary">Yuqori sifat, tozalik va mijozlar mamnuniyati — bizning ustuvor vazifamiz</p>
            </div>
            <div class="row g-4">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="panel panel-default panel-box h-100">
                        <div class="panel-heading panel-heading-custom">
                            <i class="bi bi-patch-check-fill me-2"></i>1. Tajribali Ustalar
                        </div>
                        <div class="panel-body p-4">
                            <p class="text-light mb-3">Bizning jamoamiz ko'p yillik tajribaga ega professional barberlardan tashkil topgan.</p>
                            <span class="badge bg-secondary"><i class="bi bi-star-fill text-warning me-1"></i>100% Kafolat</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="panel panel-default panel-box h-100">
                        <div class="panel-heading panel-heading-custom">
                            <i class="bi bi-droplet-half me-2"></i>2. Steril Tozalik
                        </div>
                        <div class="panel-body p-4">
                            <p class="text-light mb-3">Har bir mijozdan so'ng barcha asbob-uskunalar maxsus dezinfeksiya bosqichidan o'tkaziladi.</p>
                            <span class="badge bg-secondary"><i class="bi bi-shield-fill-check text-success me-1"></i>Xavfsiz xizmat</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-4">
                    <div class="panel panel-default panel-box h-100">
                        <div class="panel-heading panel-heading-custom">
                            <i class="bi bi-cup-hot-fill me-2"></i>3. Qulay Muhit
                        </div>
                        <div class="panel-body p-4">
                            <p class="text-light mb-3">Salonda bepul Wi-Fi, yoqimli musiqa va kutish vaqtida issiq qahva yoki choy taklif etiladi.</p>
                            <span class="badge bg-secondary"><i class="bi bi-wifi text-info me-1"></i>Bepul Wi-Fi & Qahva</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 10-shart (Yulduzcha reyting) va 11-shart (AJAX orqali fikr qo'shish) -->
    <section class="py-5 border-top border-secondary">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-12 col-lg-7">
                    <h3 class="fw-bold text-warning mb-4"><i class="bi bi-chat-quote-fill me-2"></i>Mijozlarimiz fikrlari</h3>
                    <div id="reviewsList" class="row g-3">
                        <?php foreach ($reviews as $rev): ?>
                            <div class="col-12 col-md-6">
                                <div class="panel-box p-3 h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong class="text-warning"><?= e($rev['author_name']) ?></strong>
                                        <span class="text-warning small">
                                            <?= str_repeat('★', (int)$rev['rating']) . str_repeat('☆', 5 - (int)$rev['rating']) ?>
                                        </span>
                                    </div>
                                    <p class="small mb-1"><?= e($rev['comment']) ?></p>
                                    <small class="text-secondary"><?= e(date('d.m.Y', strtotime($rev['created_at']))) ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="panel-box">
                        <div class="panel-heading-custom">
                            <i class="bi bi-star-half me-2"></i>Fikr qoldirish (AJAX)
                        </div>
                        <div class="p-4">
                            <form id="ajaxReviewForm">
                                <div class="mb-3">
                                    <label for="revName" class="form-label small fw-semibold">Ismingiz:</label>
                                    <input type="text" id="revName" name="author_name" class="form-control form-control-dark" placeholder="Masalan: Jasur" value="<?= e($user['full_name'] ?? '') ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold d-block">Bahoingiz (1-5 yulduz):</label>
                                    <!-- 10-shart: Interaktiv yulduzcha tanlash -->
                                    <div class="star-rating" id="starRatingBox">
                                        <span class="star-btn active" data-value="1">★</span>
                                        <span class="star-btn active" data-value="2">★</span>
                                        <span class="star-btn active" data-value="3">★</span>
                                        <span class="star-btn active" data-value="4">★</span>
                                        <span class="star-btn active" data-value="5">★</span>
                                    </div>
                                    <input type="hidden" name="rating" id="revRating" value="5">
                                </div>
                                <div class="mb-3">
                                    <label for="revComment" class="form-label small fw-semibold">Fikringiz:</label>
                                    <textarea id="revComment" name="comment" rows="3" class="form-control form-control-dark" placeholder="Xizmatlarimiz haqida qisqacha yozing..." required></textarea>
                                </div>
                                <div id="reviewAlert" class="mb-2"></div>
                                <button type="submit" class="btn btn-gold w-100">
                                    <i class="bi bi-send me-1"></i>Fikrni yuborish
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
