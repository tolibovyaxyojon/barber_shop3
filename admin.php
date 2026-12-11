<?php
/**
 * 5-shart: Admin sahifasi va unga faqat avtorizatsiya orqali kirish
 * 6-shart: Bazaga qo'shish (CREATE)
 * 7-shart: Turli SQL so'rovlar bilan chiqarish (READ + Filter + Search + Statistika)
 * 8-shart: Bazadagi ma'lumotlarni tahrirlash (UPDATE)
 * 9-shart: Bazadagi ma'lumotlarni o'chirish (DELETE)
 */
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';

// 5-shart: Avtorizatsiya tekshiruvi — faqat 'admin' roli kira oladi!
if (!is_admin()) {
    header('Location: auth.php?tab=login');
    exit;
}

$pageTitle = 'BarberShop - Admin Panel';
$activePage = 'admin';
$msg = '';
$errMsg = '';

// === POST amallari: CREATE, UPDATE, DELETE ===
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $act = $_POST['action'] ?? '';

    // 8-shart (UPDATE): Navbatni tahrirlash
    if ($act === 'update_appointment') {
        $id = (int)($_POST['id'] ?? 0);
        $clientName = clean_input($_POST['client_name'] ?? '');
        $phone = clean_input($_POST['phone'] ?? '');
        $branch = clean_input($_POST['branch'] ?? '');
        $serviceName = clean_input($_POST['service_name'] ?? '');
        $visitDate = clean_input($_POST['visit_date'] ?? '');
        $visitTime = clean_input($_POST['visit_time'] ?? '');
        $status = $_POST['status'] ?? 'kutilmoqda';
        $allowedStatuses = ['kutilmoqda', 'tasdiqlangan', 'bajarilgan', 'bekor_qilingan'];

        if ($id > 0 && $clientName !== '' && in_array($status, $allowedStatuses, true)) {
            $stmt = $pdo->prepare("UPDATE appointments SET client_name=?, phone=?, branch=?, service_name=?, visit_date=?, visit_time=?, status=? WHERE id=?");
            $stmt->execute([$clientName, $phone, $branch, $serviceName, $visitDate, $visitTime, $status, $id]);
            $msg = "Navbat (#{$id}) muvaffaqiyatli tahrirlandi!";
        } else {
            $errMsg = "Tahrirlashda noto'g'ri ma'lumot kiritildi.";
        }
    }

    // 9-shart (DELETE): Navbatni o'chirish
    if ($act === 'delete_appointment') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM appointments WHERE id = ?");
            $stmt->execute([$id]);
            $msg = "Navbat (#{$id}) bazadan o'chirildi.";
        }
    }

    // 6-shart (CREATE): Yangi xizmat qo'shish
    if ($act === 'add_service') {
        $sName = clean_input($_POST['name'] ?? '');
        $sCat = clean_input($_POST['category'] ?? 'soch');
        $sDur = max(5, (int)($_POST['duration_min'] ?? 30));
        $sPrice = max(0, (int)($_POST['price'] ?? 50000));
        $sDesc = clean_input($_POST['description'] ?? '');
        $sImg = clean_input($_POST['image'] ?? 'zamonaviy.png');

        if ($sName !== '' && $sDesc !== '') {
            $stmt = $pdo->prepare("INSERT INTO services (name, category, duration_min, price, description, image, badge_text) VALUES (?, ?, ?, ?, ?, ?, 'Yangi')");
            $stmt->execute([$sName, $sCat, $sDur, $sPrice, $sDesc, $sImg]);
            $msg = "Yangi xizmat bazaga qo'shildi!";
        } else {
            $errMsg = "Xizmat nomi va tavsifini to'ldiring.";
        }
    }

    // 8-shart (UPDATE): Xizmat narxini tahrirlash
    if ($act === 'update_service') {
        $id = (int)($_POST['id'] ?? 0);
        $sName = clean_input($_POST['name'] ?? '');
        $sDur = max(5, (int)($_POST['duration_min'] ?? 30));
        $sPrice = max(0, (int)($_POST['price'] ?? 0));
        if ($id > 0 && $sName !== '') {
            $stmt = $pdo->prepare("UPDATE services SET name=?, duration_min=?, price=? WHERE id=?");
            $stmt->execute([$sName, $sDur, $sPrice, $id]);
            $msg = "Xizmat (#{$id}) yangilandi!";
        }
    }

    // 9-shart (DELETE): Xizmatni o'chirish
    if ($act === 'delete_service') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
            $stmt->execute([$id]);
            $msg = "Xizmat (#{$id}) bazadan o'chirildi.";
        }
    }
}

// === 7-shart: Turli SQL so'rovlar (Filter, Qidiruv, Statistika) ===
$filterStatus = clean_input($_GET['status'] ?? '');
$filterBranch = clean_input($_GET['branch'] ?? '');
$searchQuery = clean_input($_GET['q'] ?? '');

$appointments = [];
$services = [];
$counts = ['total' => 0, 'kutilmoqda' => 0, 'tasdiqlangan' => 0, 'bajarilgan' => 0];

if ($pdo) {
    $counts['total'] = (int)$pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn();
    $counts['kutilmoqda'] = (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'kutilmoqda'")->fetchColumn();
    $counts['tasdiqlangan'] = (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'tasdiqlangan'")->fetchColumn();
    $counts['bajarilgan'] = (int)$pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'bajarilgan'")->fetchColumn();

    $where = [];
    $params = [];
    if ($filterStatus !== '') {
        $where[] = "status = ?";
        $params[] = $filterStatus;
    }
    if ($filterBranch !== '') {
        $where[] = "branch = ?";
        $params[] = $filterBranch;
    }
    if ($searchQuery !== '') {
        $where[] = "(client_name LIKE ? OR phone LIKE ? OR service_name LIKE ?)";
        $like = '%' . $searchQuery . '%';
        $params[] = $like;
        $params[] = $like;
        $params[] = $like;
    }

    $sql = "SELECT * FROM appointments";
    if (!empty($where)) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    $sql .= " ORDER BY visit_date DESC, visit_time ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $appointments = $stmt->fetchAll();

    $services = $pdo->query("SELECT * FROM services ORDER BY id ASC")->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>

    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                <div>
                    <h2 class="fw-bold text-warning mb-0"><i class="bi bi-shield-lock-fill me-2"></i>Admin Boshqaruv Paneli</h2>
                    <small class="text-secondary">Navbatlar va xizmatlarni to'liq boshqarish (CRUD + Filtr + AJAX)</small>
                </div>
                <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Chiqish</a>
            </div>

            <?php if ($msg): ?>
                <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= e($msg) ?></div>
            <?php endif; ?>
            <?php if ($errMsg): ?>
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-2"></i><?= e($errMsg) ?></div>
            <?php endif; ?>

            <!-- Statistika kartalari -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="panel-box p-3 text-center">
                        <div class="small text-secondary">Jami navbatlar</div>
                        <div class="fs-3 fw-bold text-warning"><?= $counts['total'] ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="panel-box p-3 text-center">
                        <div class="small text-secondary">Kutilmoqda</div>
                        <div class="fs-3 fw-bold text-info"><?= $counts['kutilmoqda'] ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="panel-box p-3 text-center">
                        <div class="small text-secondary">Tasdiqlangan</div>
                        <div class="fs-3 fw-bold text-primary"><?= $counts['tasdiqlangan'] ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="panel-box p-3 text-center">
                        <div class="small text-secondary">Bajarilgan</div>
                        <div class="fs-3 fw-bold text-success"><?= $counts['bajarilgan'] ?></div>
                    </div>
                </div>
            </div>

            <!-- 7-shart: Qidirish va Filtrlash formasi -->
            <div class="panel-box p-3 mb-4">
                <form method="GET" action="admin.php" class="row g-2 align-items-end">
                    <div class="col-12 col-md-4">
                        <label class="form-label small mb-1">Qidiruv (ism, telefon, xizmat):</label>
                        <input type="text" name="q" value="<?= e($searchQuery) ?>" class="form-control form-control-sm form-control-dark" placeholder="Masalan: Sardor...">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small mb-1">Holat bo'yicha:</label>
                        <select name="status" class="form-select form-select-sm form-select-dark">
                            <option value="">Barcha holatlar</option>
                            <option value="kutilmoqda" <?= $filterStatus === 'kutilmoqda' ? 'selected' : '' ?>>Kutilmoqda</option>
                            <option value="tasdiqlangan" <?= $filterStatus === 'tasdiqlangan' ? 'selected' : '' ?>>Tasdiqlangan</option>
                            <option value="bajarilgan" <?= $filterStatus === 'bajarilgan' ? 'selected' : '' ?>>Bajarilgan</option>
                            <option value="bekor_qilingan" <?= $filterStatus === 'bekor_qilingan' ? 'selected' : '' ?>>Bekor qilingan</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small mb-1">Filial bo'yicha:</label>
                        <select name="branch" class="form-select form-select-sm form-select-dark">
                            <option value="">Barcha filiallar</option>
                            <option value="Markaziy filial (Registon ko'chasi)" <?= $filterBranch === "Markaziy filial (Registon ko'chasi)" ? 'selected' : '' ?>>Markaziy filial</option>
                            <option value="Universitet filiali (Beruniy ko'chasi)" <?= $filterBranch === "Universitet filiali (Beruniy ko'chasi)" ? 'selected' : '' ?>>Universitet filiali</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-gold btn-sm flex-grow-1">Filtrlash</button>
                        <a href="admin.php" class="btn btn-outline-secondary btn-sm">Tozalash</a>
                    </div>
                </form>
            </div>

            <!-- Navbatlar jadvali (READ, UPDATE, DELETE + AJAX holat o'zgartirish) -->
            <div class="panel-box p-3 p-md-4 mb-5">
                <h4 class="text-warning mb-3"><i class="bi bi-calendar-check me-2"></i>Navbatlar ro'yxati</h4>
                <div class="table-responsive">
                    <table class="table table-dark table-striped table-hover table-bordered align-middle small mb-0 border-secondary">
                        <thead class="table-warning text-dark">
                            <tr>
                                <th>#</th>
                                <th>Mijoz</th>
                                <th>Telefon</th>
                                <th>Filial & Xizmat</th>
                                <th>Sana / Vaqt</th>
                                <th>Holat (AJAX)</th>
                                <th>Amallar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($appointments)): ?>
                                <tr><td colspan="7" class="text-center text-secondary py-4">Navbatlar topilmadi.</td></tr>
                            <?php else: ?>
                                <?php foreach ($appointments as $ap): ?>
                                    <tr>
                                        <td><?= (int)$ap['id'] ?></td>
                                        <td class="fw-bold"><?= e($ap['client_name']) ?></td>
                                        <td><?= e($ap['phone']) ?></td>
                                        <td>
                                            <div class="text-warning"><?= e($ap['service_name']) ?></div>
                                            <small class="text-secondary"><?= e($ap['branch']) ?></small>
                                        </td>
                                        <td><?= e($ap['visit_date']) ?><br><span class="badge bg-secondary"><?= e($ap['visit_time']) ?></span></td>
                                        <td>
                                            <!-- 11-shart (AJAX): Holatni sahifani yangilamasdan almashtirish -->
                                            <select class="form-select form-select-sm form-select-dark ajax-status-select" data-id="<?= (int)$ap['id'] ?>">
                                                <option value="kutilmoqda" <?= $ap['status'] === 'kutilmoqda' ? 'selected' : '' ?>>Kutilmoqda</option>
                                                <option value="tasdiqlangan" <?= $ap['status'] === 'tasdiqlangan' ? 'selected' : '' ?>>Tasdiqlangan</option>
                                                <option value="bajarilgan" <?= $ap['status'] === 'bajarilgan' ? 'selected' : '' ?>>Bajarilgan</option>
                                                <option value="bekor_qilingan" <?= $ap['status'] === 'bekor_qilingan' ? 'selected' : '' ?>>Bekor qilingan</option>
                                            </select>
                                        </td>
                                        <td class="text-nowrap">
                                            <!-- 8-shart: Tahrirlash modali tugmasi -->
                                            <button type="button" class="btn btn-outline-info btn-sm edit-app-btn"
                                                    data-bs-toggle="modal" data-bs-target="#editAppointmentModal"
                                                    data-id="<?= (int)$ap['id'] ?>"
                                                    data-name="<?= e($ap['client_name']) ?>"
                                                    data-phone="<?= e($ap['phone']) ?>"
                                                    data-branch="<?= e($ap['branch']) ?>"
                                                    data-service="<?= e($ap['service_name']) ?>"
                                                    data-date="<?= e($ap['visit_date']) ?>"
                                                    data-time="<?= e($ap['visit_time']) ?>"
                                                    data-status="<?= e($ap['status']) ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <!-- 9-shart: O'chirish formasi -->
                                            <form method="POST" action="admin.php" class="d-inline" onsubmit="return confirm('Ushbu navbatni o\'chirishga ishonchingiz komilmi?');">
                                                <input type="hidden" name="action" value="delete_appointment">
                                                <input type="hidden" name="id" value="<?= (int)$ap['id'] ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Xizmatlarni boshqarish (6-shart CREATE, 8-shart UPDATE, 9-shart DELETE) -->
            <div class="row g-4">
                <div class="col-12 col-lg-5">
                    <div class="panel-box p-4">
                        <h5 class="text-warning mb-3"><i class="bi bi-plus-circle me-2"></i>Yangi xizmat qo'shish</h5>
                        <form method="POST" action="admin.php">
                            <input type="hidden" name="action" value="add_service">
                            <div class="mb-2">
                                <label class="form-label small">Xizmat nomi:</label>
                                <input type="text" name="name" class="form-control form-control-sm form-control-dark" required>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-4">
                                    <label class="form-label small">Kategoriya:</label>
                                    <select name="category" class="form-select form-select-sm form-select-dark">
                                        <option value="soch">Soch</option>
                                        <option value="soqol">Soqol</option>
                                        <option value="bolalar">Bolalar</option>
                                        <option value="vip">VIP</option>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label class="form-label small">Vaqt (daq):</label>
                                    <input type="number" name="duration_min" value="30" class="form-control form-control-sm form-control-dark" required>
                                </div>
                                <div class="col-4">
                                    <label class="form-label small">Narx (so'm):</label>
                                    <input type="number" name="price" value="50000" class="form-control form-control-sm form-control-dark" required>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small">Rasm:</label>
                                <select name="image" class="form-select form-select-sm form-select-dark">
                                    <option value="zamonaviy.png">zamonaviy.png</option>
                                    <option value="soqol.png">soqol.png</option>
                                    <option value="bolalar.png">bolalar.png</option>
                                    <option value="ish_1.png">ish_1.png</option>
                                    <option value="ish_2.png">ish_2.png</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Tavsif:</label>
                                <textarea name="description" rows="2" class="form-control form-control-sm form-control-dark" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-gold btn-sm w-100">Xizmatni qo'shish</button>
                        </form>
                    </div>
                </div>

                <div class="col-12 col-lg-7">
                    <div class="panel-box p-4">
                        <h5 class="text-warning mb-3"><i class="bi bi-scissors me-2"></i>Mavjud xizmatlarni tahrirlash / o'chirish</h5>
                        <div class="table-responsive">
                            <table class="table table-dark table-sm table-bordered align-middle small mb-0 border-secondary">
                                <thead class="table-warning text-dark">
                                    <tr>
                                        <th>Xizmat nomi</th>
                                        <th style="width:90px;">Vaqt</th>
                                        <th style="width:120px;">Narx</th>
                                        <th>Amal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($services as $srv): ?>
                                        <tr>
                                            <form method="POST" action="admin.php">
                                                <input type="hidden" name="action" value="update_service">
                                                <input type="hidden" name="id" value="<?= (int)$srv['id'] ?>">
                                                <td><input type="text" name="name" value="<?= e($srv['name']) ?>" class="form-control form-control-sm form-control-dark"></td>
                                                <td><input type="number" name="duration_min" value="<?= (int)$srv['duration_min'] ?>" class="form-control form-control-sm form-control-dark"></td>
                                                <td><input type="number" name="price" value="<?= (int)$srv['price'] ?>" class="form-control form-control-sm form-control-dark"></td>
                                                <td class="text-nowrap">
                                                    <button type="submit" class="btn btn-outline-success btn-sm" title="Saqlash"><i class="bi bi-check-lg"></i></button>
                                            </form>
                                            <form method="POST" action="admin.php" class="d-inline" onsubmit="return confirm('Xizmatni o\'chirishga ishonchingiz komilmi?');">
                                                <input type="hidden" name="action" value="delete_service">
                                                <input type="hidden" name="id" value="<?= (int)$srv['id'] ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="O'chirish"><i class="bi bi-trash"></i></button>
                                            </form>
                                                </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8-shart: Navbatni tahrirlash modali -->
    <div class="modal fade" id="editAppointmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark border-warning text-light">
                <form method="POST" action="admin.php">
                    <input type="hidden" name="action" value="update_appointment">
                    <input type="hidden" name="id" id="editAppId">
                    <div class="modal-header border-secondary">
                        <h5 class="modal-title text-warning"><i class="bi bi-pencil-square me-2"></i>Navbatni tahrirlash</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label small">Mijoz ismi:</label>
                            <input type="text" name="client_name" id="editAppName" class="form-control form-control-dark" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Telefon:</label>
                            <input type="text" name="phone" id="editAppPhone" class="form-control form-control-dark" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Filial:</label>
                            <input type="text" name="branch" id="editAppBranch" class="form-control form-control-dark" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Xizmat:</label>
                            <input type="text" name="service_name" id="editAppService" class="form-control form-control-dark" required>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small">Sana:</label>
                                <input type="date" name="visit_date" id="editAppDate" class="form-control form-control-dark" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small">Vaqt:</label>
                                <input type="time" name="visit_time" id="editAppTime" class="form-control form-control-dark" required>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">Holat:</label>
                            <select name="status" id="editAppStatus" class="form-select form-select-dark">
                                <option value="kutilmoqda">Kutilmoqda</option>
                                <option value="tasdiqlangan">Tasdiqlangan</option>
                                <option value="bajarilgan">Bajarilgan</option>
                                <option value="bekor_qilingan">Bekor qilingan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-secondary">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Bekor qilish</button>
                        <button type="submit" class="btn btn-gold btn-sm">Saqlash</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
