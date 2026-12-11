/**
 * BarberShop - Interaktiv JavaScript (10-shart) va AJAX (11-shart) skriptlari
 */

document.addEventListener('DOMContentLoaded', function () {
    // Bootstrap Tooltip va Popoverlarni faollashtirish
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
    document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => new bootstrap.Popover(el));

    // =========================================================================
    // 10-SHART: JAVASCRIPT INTERAKTIVLIK (8 ta interaktiv funksionallik)
    // =========================================================================

    // 1-JS: Mavzuni almashtirish (Dark / Light mode) + Cookie saqlash
    const themeBtn = document.getElementById('themeToggleBtn');
    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            const isLight = document.body.classList.toggle('light-theme');
            document.cookie = 'barber_theme=' + (isLight ? 'light' : 'dark') + '; path=/; max-age=2592000';
            themeBtn.innerHTML = isLight
                ? '<i class="bi bi-moon-stars-fill"></i>'
                : '<i class="bi bi-sun-fill"></i>';
        });
    }

    // 2-JS: Tepaga qaytish (Scroll-to-top) tugmasi
    const scrollTopBtn = document.getElementById('scrollTopBtn');
    if (scrollTopBtn) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 250) {
                scrollTopBtn.classList.add('show');
            } else {
                scrollTopBtn.classList.remove('show');
            }
        });
        scrollTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 3-JS: Xizmatlar sahifasida kategoriya bo'yicha jonli filtr
    const filterButtons = document.querySelectorAll('#categoryFilterGroup .filter-btn');
    const serviceCards = document.querySelectorAll('.service-card-item');
    if (filterButtons.length > 0) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const cat = this.dataset.category;
                filterButtons.forEach(b => {
                    b.classList.remove('btn-gold', 'active');
                    b.classList.add('btn-outline-gold');
                });
                this.classList.remove('btn-outline-gold');
                this.classList.add('btn-gold', 'active');

                serviceCards.forEach(card => {
                    if (cat === 'all' || card.dataset.category === cat) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    }

    // 4-JS: Narxlar sahifasida jonli Xizmat Kalkulyatori
    function updateCalculator() {
        const listEl = document.getElementById('calcSelectedList');
        const timeEl = document.getElementById('calcTotalTime');
        const priceEl = document.getElementById('calcTotalPrice');
        if (!listEl || !timeEl || !priceEl) return;

        const checked = document.querySelectorAll('.calc-checkbox:checked');
        let totalPrice = 0;
        let totalTime = 0;

        if (checked.length === 0) {
            listEl.innerHTML = '<li class="list-group-item bg-transparent text-secondary border-secondary small">Hali xizmat tanlanmagan</li>';
        } else {
            listEl.innerHTML = '';
            checked.forEach(cb => {
                const name = cb.dataset.name;
                const price = parseInt(cb.dataset.price, 10) || 0;
                const dur = parseInt(cb.dataset.duration, 10) || 0;
                totalPrice += price;
                totalTime += dur;

                const li = document.createElement('li');
                li.className = 'list-group-item bg-transparent text-light border-secondary small d-flex justify-content-between';
                li.innerHTML = `<span>${escapeHtml(name)}</span><span class="text-warning">${price.toLocaleString('en-US')} so'm</span>`;
                listEl.appendChild(li);
            });
        }
        timeEl.textContent = totalTime + ' daqiqa';
        priceEl.textContent = totalPrice.toLocaleString('en-US') + " so'm";
    }

    document.addEventListener('change', function (e) {
        if (e.target.classList.contains('calc-checkbox')) {
            updateCalculator();
        }
    });
    const calcResetBtn = document.getElementById('calcResetBtn');
    if (calcResetBtn) {
        calcResetBtn.addEventListener('click', function () {
            document.querySelectorAll('.calc-checkbox').forEach(cb => cb.checked = false);
            updateCalculator();
        });
    }

    // 5-JS: Ishlarimiz sahifasida Fotogalereya Lightbox Modal
    const lightboxModalEl = document.getElementById('lightboxModal');
    if (lightboxModalEl) {
        const lightboxModal = new bootstrap.Modal(lightboxModalEl);
        const lightboxImg = document.getElementById('lightboxImg');
        const lightboxCaption = document.getElementById('lightboxCaption');

        document.querySelectorAll('.gallery-clickable').forEach(img => {
            img.addEventListener('click', function () {
                lightboxImg.src = this.src;
                lightboxCaption.textContent = this.dataset.caption || this.alt;
                lightboxModal.show();
            });
        });
    }

    // 6-JS: Bosh sahifada Interaktiv Yulduzcha Reytingi (1-5)
    const starBtns = document.querySelectorAll('#starRatingBox .star-btn');
    const revRatingInput = document.getElementById('revRating');
    if (starBtns.length > 0 && revRatingInput) {
        starBtns.forEach(star => {
            star.addEventListener('click', function () {
                const val = parseInt(this.dataset.value, 10);
                revRatingInput.value = val;
                starBtns.forEach(s => {
                    s.classList.toggle('active', parseInt(s.dataset.value, 10) <= val);
                });
            });
        });
    }

    // 7-JS: Parolni ko'rsatish / yashirish tugmasi (auth.php)
    document.querySelectorAll('.toggle-password-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.target);
            if (!target) return;
            const isPass = target.type === 'password';
            target.type = isPass ? 'text' : 'password';
            this.innerHTML = isPass ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    });

    // 8-JS: Admin panelda Tahrirlash modalini avtomatik to'ldirish
    document.querySelectorAll('.edit-app-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('editAppId').value = this.dataset.id;
            document.getElementById('editAppName').value = this.dataset.name;
            document.getElementById('editAppPhone').value = this.dataset.phone;
            document.getElementById('editAppBranch').value = this.dataset.branch;
            document.getElementById('editAppService').value = this.dataset.service;
            document.getElementById('editAppDate').value = this.dataset.date;
            document.getElementById('editAppTime').value = this.dataset.time;
            document.getElementById('editAppStatus').value = this.dataset.status;
        });
    });

    // =========================================================================
    // 11-SHART: AJAX ASINXRON AMALLAR (7 ta PHP server bilan fon almashinuvi)
    // =========================================================================

    // 1-AJAX: Ro'yxatdan o'tishda login band/bo'shligini tekshirish
    const regUsername = document.getElementById('regUsername');
    const usernameCheckMsg = document.getElementById('usernameCheckMsg');
    if (regUsername && usernameCheckMsg) {
        let userTimer = null;
        regUsername.addEventListener('input', function () {
            clearTimeout(userTimer);
            const val = this.value.trim();
            if (val.length < 3) {
                usernameCheckMsg.innerHTML = '<span class="text-secondary">Kamida 3 ta belgi yozing...</span>';
                return;
            }
            userTimer = setTimeout(() => {
                fetch('ajax.php?action=check_username&username=' + encodeURIComponent(val))
                    .then(r => r.json())
                    .then(data => {
                        usernameCheckMsg.innerHTML = data.available
                            ? '<span class="text-success"><i class="bi bi-check-circle me-1"></i>' + escapeHtml(data.message) + '</span>'
                            : '<span class="text-danger"><i class="bi bi-x-circle me-1"></i>' + escapeHtml(data.message) + '</span>';
                    });
            }, 300);
        });
    }

    // 2-AJAX: Navbat sahifasida tanlangan sana va filial bo'yicha band vaqtlarni tekshirish
    const branchInput = document.getElementById('branch');
    const dateInput = document.getElementById('date');
    const busySlotsBox = document.getElementById('busySlotsBox');
    function loadBusySlots() {
        if (!branchInput || !dateInput || !busySlotsBox) return;
        const b = branchInput.value;
        const d = dateInput.value;
        if (!b || !d) return;

        fetch(`ajax.php?action=check_slots&branch=${encodeURIComponent(b)}&date=${encodeURIComponent(d)}`)
            .then(r => r.json())
            .then(data => {
                if (data.ok && data.slots.length > 0) {
                    busySlotsBox.innerHTML = '<i class="bi bi-exclamation-circle text-warning me-1"></i>Ushbu kunda band vaqtlar: ' +
                        data.slots.map(t => `<span class="badge bg-danger me-1">${escapeHtml(t)}</span>`).join('');
                } else {
                    busySlotsBox.innerHTML = '<i class="bi bi-check-circle text-success me-1"></i>Ushbu kunda hozircha barcha vaqtlar bo\'sh!';
                }
            })
            .catch(() => {});
    }
    if (branchInput && dateInput) {
        branchInput.addEventListener('change', loadBusySlots);
        dateInput.addEventListener('change', loadBusySlots);
        loadBusySlots();
    }

    // 3-AJAX: Navbatga yozilish formasini fon rejimida yuborish (Validatsiya + Bazaga saqlash)
    const bookingForm = document.getElementById('bookingForm');
    const bookingAlert = document.getElementById('bookingAjaxAlert');
    if (bookingForm && bookingAlert) {
        bookingForm.addEventListener('submit', function (e) {
            e.preventDefault();

            // 3-shart: Klient tomonidan validatsiya
            const nameVal = document.getElementById('name').value.trim();
            const phoneVal = document.getElementById('phone').value.trim();
            const phoneDigits = phoneVal.replace(/\D/g, '');
            const serviceVal = document.getElementById('service').value;
            const ofertaEl = document.getElementById('bookingOferta');

            if (nameVal.length < 2) {
                bookingAlert.innerHTML = '<div class="alert alert-danger small">Iltimos, ismingizni to\'g\'ri kiriting (kamida 2 harf).</div>';
                return;
            }
            if (phoneDigits.length < 9 || phoneDigits.length > 12) {
                bookingAlert.innerHTML = '<div class="alert alert-danger small">Telefon raqami noto\'g\'ri. Masalan: +998 91 406 15 16</div>';
                return;
            }
            if (!serviceVal) {
                bookingAlert.innerHTML = '<div class="alert alert-danger small">Iltimos, xizmat turini tanlang.</div>';
                return;
            }
            if (ofertaEl && !ofertaEl.checked) {
                bookingAlert.innerHTML = '<div class="alert alert-danger small">Iltimos, Ommaviy oferta shartlariga rozilik belgisini qo\'ying.</div>';
                return;
            }

            const formData = new FormData(bookingForm);
            formData.append('action', 'book_appointment');

            fetch('ajax.php', { method: 'POST', body: formData })
                .then(r => r.json())
                .then(data => {
                    if (data.ok) {
                        bookingAlert.innerHTML = '<div class="alert alert-success"><i class="bi bi-check-circle-fill me-2"></i>' + escapeHtml(data.message) + '</div>';
                        bookingForm.reset();
                        loadBusySlots();
                    } else {
                        const errs = (data.errors || [data.message]).map(m => `<li>${escapeHtml(m)}</li>`).join('');
                        bookingAlert.innerHTML = `<div class="alert alert-danger small"><ul class="mb-0 ps-3">${errs}</ul></div>`;
                    }
                })
                .catch(() => {
                    bookingAlert.innerHTML = '<div class="alert alert-danger small">Server bilan bog\'lanishda xatolik yuz berdi.</div>';
                });
        });
    }

    // 4-AJAX: Narxlar jadvalida jonli qidiruv va saralash
    const ajaxSearchInput = document.getElementById('ajaxServiceSearch');
    const ajaxSortSelect = document.getElementById('ajaxServiceSort');
    const pricesTableBody = document.getElementById('pricesTableBody');
    if (ajaxSearchInput && ajaxSortSelect && pricesTableBody) {
        let searchTimer = null;
        function fetchServicesTable() {
            const q = ajaxSearchInput.value.trim();
            const sort = ajaxSortSelect.value;
            fetch(`ajax.php?action=search_services&q=${encodeURIComponent(q)}&sort=${encodeURIComponent(sort)}`)
                .then(r => r.json())
                .then(data => {
                    if (!data.ok) return;
                    if (data.services.length === 0) {
                        pricesTableBody.innerHTML = '<tr><td colspan="4" class="text-center text-secondary py-4">Hech qanday xizmat topilmadi.</td></tr>';
                        return;
                    }
                    pricesTableBody.innerHTML = data.services.map(s => `
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input calc-checkbox"
                                       data-name="${escapeHtml(s.name)}"
                                       data-price="${s.price}"
                                       data-duration="${s.duration_min}">
                            </td>
                            <td class="fw-semibold text-info">${escapeHtml(s.name)}</td>
                            <td><span class="badge bg-secondary">${s.duration_min} daqiqa</span></td>
                            <td class="fw-bold text-warning">${Number(s.price).toLocaleString('en-US')} so'm</td>
                        </tr>
                    `).join('');
                    updateCalculator();
                });
        }
        ajaxSearchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(fetchServicesTable, 250);
        });
        ajaxSortSelect.addEventListener('change', fetchServicesTable);
    }

    // 5-AJAX: Xizmatga "Like" (yoqtirish) bosish
    document.querySelectorAll('.like-service-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.dataset.id;
            const countSpan = this.querySelector('.like-count');
            const fd = new FormData();
            fd.append('action', 'like_service');
            fd.append('id', id);

            fetch('ajax.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(data => {
                    if (data.ok && countSpan) {
                        countSpan.textContent = data.likes;
                        this.classList.remove('btn-outline-danger');
                        this.classList.add('btn-danger');
                    }
                });
        });
    });

    // 6-AJAX: Bosh sahifada mijoz fikrini sahifani yangilamasdan qo'shish
    const ajaxReviewForm = document.getElementById('ajaxReviewForm');
    if (ajaxReviewForm) {
        ajaxReviewForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const alertBox = document.getElementById('reviewAlert');
            const fd = new FormData(ajaxReviewForm);
            fd.append('action', 'add_review');

            fetch('ajax.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(data => {
                    if (data.ok) {
                        alertBox.innerHTML = '<div class="alert alert-success small py-2">' + escapeHtml(data.message) + '</div>';
                        const rev = data.review;
                        const stars = '★'.repeat(rev.rating) + '☆'.repeat(5 - rev.rating);
                        const cardHtml = `
                            <div class="col-12 col-md-6">
                                <div class="panel-box p-3 h-100 border-warning">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong class="text-warning">${escapeHtml(rev.author_name)}</strong>
                                        <span class="text-warning small">${stars}</span>
                                    </div>
                                    <p class="small mb-1">${escapeHtml(rev.comment)}</p>
                                    <small class="text-secondary">${escapeHtml(rev.date)}</small>
                                </div>
                            </div>`;
                        document.getElementById('reviewsList').insertAdjacentHTML('afterbegin', cardHtml);
                        ajaxReviewForm.reset();
                    } else {
                        alertBox.innerHTML = '<div class="alert alert-danger small py-2">' + escapeHtml(data.message) + '</div>';
                    }
                });
        });
    }

    // 7-AJAX (Admin): Navbat holatini fon rejimida yangilash
    document.querySelectorAll('.ajax-status-select').forEach(sel => {
        sel.addEventListener('change', function () {
            const fd = new FormData();
            fd.append('action', 'update_status');
            fd.append('id', this.dataset.id);
            fd.append('status', this.value);

            fetch('ajax.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(data => {
                    if (data.ok) {
                        this.classList.add('border-success');
                        setTimeout(() => this.classList.remove('border-success'), 1000);
                    } else {
                        alert(data.message || 'Xatolik yuz berdi');
                    }
                });
        });
    });

    // XSS himoyasi uchun yordamchi JS funksiya
    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }
});
