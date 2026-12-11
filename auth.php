<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = "BarberShop - Kirish va Ro'yxatdan o'tish";
$activePage = 'auth';

if (is_logged_in()) {
    header('Location: ' . (is_admin() ? 'admin.php' : 'index.php'));
    exit;
}

$tab = $_GET['tab'] ?? 'login';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $action = $_POST['auth_action'] ?? '';

    // 4-shart: Login orqali kirish (Sessiya + Kuki)
    if ($action === 'login') {
        $tab = 'login';
        $username = clean_input($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $remember = isset($_POST['remember']);

        if ($username === '' || $password === '') {
            $error = "Login va parolni kiriting.";
        } elseif (empty($_POST['oferta'])) {
            $error = "Tizimga kirish uchun Ommaviy oferta shartlariga rozilik bildirishingiz kerak.";
        } else {
            // 2-shart: Prepared statement
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $userRow = $stmt->fetch();

            if ($userRow && password_verify($password, $userRow['password_hash'])) {
                login_user_session($userRow, $remember);
                header('Location: ' . ($userRow['role'] === 'admin' ? 'admin.php' : 'index.php'));
                exit;
            } else {
                $error = "Login yoki parol noto'g'ri!";
            }
        }
    }

    // 4-shart: Yangi foydalanuvchini ro'yxatdan o'tkazish
    if ($action === 'register') {
        $tab = 'register';
        $fullName = clean_input($_POST['full_name'] ?? '');
        $username = clean_input($_POST['username'] ?? '');
        $phone = clean_input($_POST['phone'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        // 3-shart: Validatsiya
        if (mb_strlen($fullName) < 2) {
            $error = "Ism-familiya kamida 2 ta harf bo'lishi kerak.";
        } elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
            $error = "Login 3-30 ta lotin harfi, raqam yoki _ belgisidan iborat bo'lishi kerak.";
        } elseif (!is_valid_phone($phone)) {
            $error = "Telefon raqami noto'g'ri formatda.";
        } elseif (strlen($password) < 6) {
            $error = "Parol kamida 6 ta belgidan iborat bo'lishi kerak.";
        } elseif (empty($_POST['oferta'])) {
            $error = "Ro'yxatdan o'tish uchun Oferta shartlariga rozilik bildirishingiz kerak.";
        } else {
            $exists = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $exists->execute([$username]);
            if ($exists->fetch()) {
                $error = "Bu login allaqachon band! Boshqa login tanlang.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $pdo->prepare("INSERT INTO users (full_name, username, phone, password_hash, role) VALUES (?, ?, ?, ?, 'user')");
                $ins->execute([$fullName, $username, $phone, $hash]);

                $newUser = [
                    'id' => $pdo->lastInsertId(),
                    'full_name' => $fullName,
                    'username' => $username,
                    'phone' => $phone,
                    'role' => 'user',
                ];
                login_user_session($newUser, true);
                header('Location: index.php');
                exit;
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-5">
                    <div class="panel-box">
                        <div class="panel-heading-custom text-center">
                            <i class="bi bi-person-lock me-2"></i>Tizimga Kirish / Ro'yxatdan O'tish
                        </div>
                        <div class="p-4">
                            <!-- Bitta oynada tablar (alohida linksiz) -->
                            <ul class="nav nav-pills nav-fill mb-4" id="authTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link <?= $tab === 'login' ? 'active bg-warning text-dark fw-bold' : 'text-light' ?>" id="login-tab" data-bs-toggle="pill" data-bs-target="#loginPane" type="button" role="tab">Kirish</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link <?= $tab === 'register' ? 'active bg-warning text-dark fw-bold' : 'text-light' ?>" id="register-tab" data-bs-toggle="pill" data-bs-target="#registerPane" type="button" role="tab">Ro'yxatdan o'tish</button>
                                </li>
                            </ul>

                            <?php if ($error): ?>
                                <div class="alert alert-danger small"><i class="bi bi-exclamation-circle me-1"></i><?= e($error) ?></div>
                            <?php endif; ?>

                            <div class="tab-content">
                                <!-- Kirish tabi -->
                                <div class="tab-pane fade <?= $tab === 'login' ? 'show active' : '' ?>" id="loginPane" role="tabpanel">
                                    <form method="POST" action="auth.php" autocomplete="off">
                                        <input type="hidden" name="auth_action" value="login">
                                        <div class="mb-3">
                                            <label for="loginUsername" class="form-label small fw-semibold">Login:</label>
                                            <input type="text" id="loginUsername" name="username" class="form-control form-control-dark"
                                                   value="<?= e($_POST['username'] ?? '') ?>" placeholder="Loginingizni kiriting"
                                                   autocomplete="off" readonly onfocus="this.removeAttribute('readonly');" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="loginPassword" class="form-label small fw-semibold">Parol:</label>
                                            <div class="input-group">
                                                <input type="password" id="loginPassword" name="password" class="form-control form-control-dark"
                                                       placeholder="Parolingizni kiriting" autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly');" required>
                                                <button type="button" class="btn btn-outline-secondary toggle-password-btn" data-target="loginPassword">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                                            <label class="form-check-label small text-secondary" for="rememberMe">
                                                Meni eslab qol (Cookie orqali 7 kun)
                                            </label>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="oferta" id="loginOferta" value="1" required>
                                            <label class="form-check-label small text-secondary" for="loginOferta">
                                                Men <a href="#" class="text-warning text-decoration-underline" data-bs-toggle="modal" data-bs-target="#ofertaModal">Ommaviy oferta shartlari</a> bilan tanishdim va roziman.
                                            </label>
                                        </div>
                                        <button type="submit" class="btn btn-gold w-100">
                                            <i class="bi bi-box-arrow-in-right me-1"></i>Kirish
                                        </button>
                                    </form>
                                </div>

                                <!-- Ro'yxatdan o'tish tabi -->
                                <div class="tab-pane fade <?= $tab === 'register' ? 'show active' : '' ?>" id="registerPane" role="tabpanel">
                                    <form method="POST" action="auth.php" autocomplete="off">
                                        <input type="hidden" name="auth_action" value="register">
                                        <div class="mb-3">
                                            <label for="regName" class="form-label small fw-semibold">To'liq ismingiz:</label>
                                            <input type="text" id="regName" name="full_name" class="form-control form-control-dark"
                                                   value="<?= e($_POST['full_name'] ?? '') ?>" placeholder="Masalan: Jasur Karimov" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="regUsername" class="form-label small fw-semibold">Login (username):</label>
                                            <input type="text" id="regUsername" name="username" class="form-control form-control-dark"
                                                   value="<?= e($_POST['username'] ?? '') ?>" placeholder="jasur_01" autocomplete="off" required>
                                            <div id="usernameCheckMsg" class="small mt-1"></div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="regPhone" class="form-label small fw-semibold">Telefon raqami:</label>
                                            <input type="tel" id="regPhone" name="phone" class="form-control form-control-dark"
                                                   value="<?= e($_POST['phone'] ?? '') ?>" placeholder="+998 90 123 45 67" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="regPassword" class="form-label small fw-semibold">Parol (kamida 6 belgi):</label>
                                            <div class="input-group">
                                                <input type="password" id="regPassword" name="password" class="form-control form-control-dark" autocomplete="new-password" required minlength="6">
                                                <button type="button" class="btn btn-outline-secondary toggle-password-btn" data-target="regPassword">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input" type="checkbox" name="oferta" id="regOferta" value="1" required>
                                            <label class="form-check-label small text-secondary" for="regOferta">
                                                Men <a href="#" class="text-warning text-decoration-underline" data-bs-toggle="modal" data-bs-target="#ofertaModal">Ommaviy oferta shartlari</a> bilan tanishdim va roziman.
                                            </label>
                                        </div>
                                        <button type="submit" class="btn btn-gold w-100">
                                            <i class="bi bi-person-plus-fill me-1"></i>Ro'yxatdan o'tish
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
