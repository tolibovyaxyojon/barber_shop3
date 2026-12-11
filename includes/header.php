<?php
// Umumiy Header va Navbar (barcha sahifalar uchun yagona)
$pageTitle = $pageTitle ?? 'BarberShop - Sartaroshxona';
$activePage = $activePage ?? 'index';
$user = current_user();
$savedTheme = $_COOKIE['barber_theme'] ?? 'dark';
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BarberShop sartaroshxonasi: zamonaviy soch turmaklari, soqol parvarishi va onlayn navbat tizimi.">
    <title><?= e($pageTitle) ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Maxsus CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-dark text-light <?= $savedTheme === 'light' ? 'light-theme' : '' ?>">

    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg navbar-dark custom-navbar py-2">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2" href="index.php" data-bs-toggle="tooltip" data-bs-placement="bottom" title="BarberShop Bosh sahifasi">
                    <img src="logo.png" alt="Logotip" class="logo-img img-fluid">
                    <span class="logo-text">BarberShop</span>
                </a>

                <?php if ($user): ?>
                <button class="navbar-toggler border-warning" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Menyuni ochish">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'index' ? 'active' : '' ?>" href="index.php"><i class="bi bi-house-door-fill me-1"></i>Bosh sahifa</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'xizmatlar' ? 'active' : '' ?>" href="xizmatlar.php"><i class="bi bi-scissors me-1"></i>Xizmatlar</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'narxlar' ? 'active' : '' ?>" href="narxlar.php"><i class="bi bi-cash-coin me-1"></i>Narxlar</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'ishlar' ? 'active' : '' ?>" href="ishlar.php"><i class="bi bi-images me-1"></i>Ishlarimiz</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $activePage === 'boglanish' ? 'active' : '' ?>" href="boglanish.php"><i class="bi bi-calendar2-check-fill me-1"></i>Navbat</a>
                        </li>
                        <?php if (is_admin()): ?>
                        <li class="nav-item">
                            <a class="nav-link text-warning <?= $activePage === 'admin' ? 'active' : '' ?>" href="admin.php"><i class="bi bi-shield-lock-fill me-1"></i>Admin</a>
                        </li>
                        <?php endif; ?>
                    </ul>

                    <div class="d-flex align-items-center gap-2 ms-lg-3 mt-2 mt-lg-0">
                        <!-- 10-shart (Interaktivlik): Yorug'/Qorong'i rejim tugmasi (Kuki bilan saqlanadi) -->
                        <button type="button" id="themeToggleBtn" class="btn btn-outline-warning btn-sm" data-bs-toggle="tooltip" title="Mavzuni almashtirish">
                            <i class="bi <?= $savedTheme === 'light' ? 'bi-moon-stars-fill' : 'bi-sun-fill' ?>"></i>
                        </button>

                        <!-- 4-shart: Foydalanuvchi sessiyasi boshqaruvi -->
                        <div class="dropdown">
                            <button class="btn btn-gold btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i><?= e($user['full_name']) ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow">
                                <li><span class="dropdown-item-text small text-secondary">Login: <strong class="text-warning"><?= e($user['username']) ?></strong></span></li>
                                <li><span class="dropdown-item-text small text-secondary">Rol: <span class="badge bg-secondary"><?= e($user['role']) ?></span></span></li>
                                <li><hr class="dropdown-divider border-secondary"></li>
                                <?php if (is_admin()): ?>
                                    <li><a class="dropdown-item text-warning" href="admin.php"><i class="bi bi-speedometer2 me-2"></i>Admin panel</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="boglanish.php"><i class="bi bi-calendar-plus me-2"></i>Navbat olish</a></li>
                                <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Chiqish</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                    <button type="button" id="themeToggleBtn" class="btn btn-outline-warning btn-sm" data-bs-toggle="tooltip" title="Mavzuni almashtirish">
                        <i class="bi <?= $savedTheme === 'light' ? 'bi-moon-stars-fill' : 'bi-sun-fill' ?>"></i>
                    </button>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <?php if (!empty($db_error)): ?>
        <div class="container mt-3">
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                <div>
                    <strong>Ma'lumotlar bazasi ulanmagan!</strong><br>
                    <small><?= e($db_error) ?></small><br>
                    <small class="text-muted">XAMPP / OpenServer dasturida MySQL xizmatini yoqing va sahifani yangilang.</small>
                </div>
            </div>
        </div>
    <?php endif; ?>
