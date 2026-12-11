<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
require_login();

$pageTitle = 'BarberShop - Ishlarimiz';
$activePage = 'ishlar';

require_once __DIR__ . '/includes/header.php';
?>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold text-warning text-uppercase">
                    <i class="bi bi-camera-reels-fill me-2"></i>Bizning ishlarimiz va media
                </h2>
                <p class="text-secondary lead fs-6">Sartaroshxonamiz jarayoni, video lavhalar va qilingan ishlar namunalari</p>
            </div>

            <!-- Video va Audio bloklari -->
            <div class="row g-4 mb-5">
                <div class="col-12 col-md-6">
                    <div class="panel-box h-100 p-4">
                        <h3 class="h5 fw-bold text-warning mb-3">
                            <i class="bi bi-play-btn-fill text-danger me-2"></i>Jarayon videosi
                        </h3>
                        <div class="ratio ratio-16x9 rounded overflow-hidden border border-secondary mb-3">
                            <video controls class="w-100 h-100">
                                <source src="video.mp4" type="video/mp4">
                                Sizning brauzeringiz videoni qo'llab-quvvatlamaydi.
                            </video>
                        </div>
                        <p class="small text-secondary mb-0">
                            <i class="bi bi-info-circle text-warning me-1"></i>Ustalarimizning real ish jarayonidan qisqa videolavha.
                        </p>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="panel-box h-100 p-4 d-flex flex-column justify-content-between">
                        <div>
                            <h3 class="h5 fw-bold text-warning mb-3">
                                <i class="bi bi-music-note-beamed text-info me-2"></i>Salon atmosferasi / Audiotabrik
                            </h3>
                            <p class="text-light small mb-4">
                                Salonimizda mijozlarimiz dam olishi uchun yoqimli fon musiqasi yangrab turadi:
                            </p>
                            <div class="bg-dark p-3 rounded-3 border border-warning mb-3 shadow-sm">
                                <audio controls class="w-100">
                                    <source src="audio.mp3" type="audio/mpeg">
                                    Sizning brauzeringiz audioni qo'llab-quvvatlamaydi.
                                </audio>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="badge bg-secondary"><i class="bi bi-soundwave me-1"></i>MP3 Audio</span>
                            <button type="button" class="btn btn-outline-gold btn-sm" data-bs-toggle="popover" data-bs-placement="top" data-bs-title="Salon musiqasi" data-bs-content="Mijozlar xohishiga ko'ra sokin jazz, lo-fi yoki milliy taronalar qo'yib beriladi.">
                                <i class="bi bi-headphones me-1"></i>Audio haqida
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fotogalereya (10-shart: Rasmga bosganda JS Lightbox modalda kattalashtirish) -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="h4 fw-bold mb-0"><i class="bi bi-images text-warning me-2"></i>Fotogalereya</h3>
                <span class="text-secondary small"><i class="bi bi-zoom-in me-1"></i>Kattalashtirish uchun rasmga bosing</span>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card custom-card h-100">
                        <img src="ish_1.png" class="gallery-img img-thumbnail bg-dark border-secondary gallery-clickable" alt="Fade va teksturali soch turmagi" data-caption="Zamonaviy Crop & Fade turmagi">
                        <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                            <span class="small fw-semibold"><i class="bi bi-person-badge text-warning me-1"></i>Fade & Tekstura</span>
                            <span class="badge bg-warning text-dark">#1</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card custom-card h-100">
                        <img src="ish_2.png" class="gallery-img img-thumbnail bg-dark border-secondary gallery-clickable" alt="Chiziqli dizayn va soqol konturi" data-caption="Ideal soqol konturi va chiziqlar">
                        <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                            <span class="small fw-semibold"><i class="bi bi-person-badge text-warning me-1"></i>Kontur & Soqol</span>
                            <span class="badge bg-warning text-dark">#2</span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-4">
                    <div class="card custom-card h-100">
                        <img src="ish_3.png" class="gallery-img img-thumbnail bg-dark border-secondary gallery-clickable" alt="Bolalar uchun kreativ turmak" data-caption="Kreativ Hair Tattoo (Yulduz)">
                        <div class="card-body py-2 px-3 d-flex justify-content-between align-items-center">
                            <span class="small fw-semibold"><i class="bi bi-person-badge text-warning me-1"></i>Hair Tattoo (Yulduz)</span>
                            <span class="badge bg-warning text-dark">#3</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carousel -->
            <div class="panel-box p-3 p-md-4">
                <h4 class="text-warning mb-3 text-center"><i class="bi bi-collection-play-fill me-2"></i>Ishlarimiz Slayder Ko'rinishida</h4>
                <div id="worksCarousel" class="carousel slide rounded-3 overflow-hidden" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#worksCarousel" data-bs-slide-to="0" class="active"></button>
                        <button type="button" data-bs-target="#worksCarousel" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#worksCarousel" data-bs-slide-to="2"></button>
                    </div>
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="ish_1.png" class="d-block w-100" alt="Ish 1">
                            <div class="carousel-caption">
                                <h5 class="text-warning fw-bold">Zamonaviy Crop & Fade</h5>
                                <p class="small mb-0">Yoshlar orasida eng ommabop turmaklardan biri.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="ish_2.png" class="d-block w-100" alt="Ish 2">
                            <div class="carousel-caption">
                                <h5 class="text-warning fw-bold">Ideal Soqol va Chiziqlar</h5>
                                <p class="small mb-0">Aniq geometriya va uzoq saqlanuvchi shakl.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="ish_3.png" class="d-block w-100" alt="Ish 3">
                            <div class="carousel-caption">
                                <h5 class="text-warning fw-bold">Kreativ Hair-Art</h5>
                                <p class="small mb-0">Maxsus chizmalar bilan boyitilgan soch turmagi.</p>
                            </div>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#worksCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#worksCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- 10-shart (Interaktivlik): Rasmni kattalashtirib ko'rsatish (Lightbox Modal) -->
    <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark border-warning text-light">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-warning" id="lightboxCaption">Rasm</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Yopish"></button>
                </div>
                <div class="modal-body text-center p-2">
                    <img src="" id="lightboxImg" class="img-fluid rounded" alt="Kattalashtirilgan rasm">
                </div>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
