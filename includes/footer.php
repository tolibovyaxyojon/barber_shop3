    <!-- Footer -->
    <footer class="text-center text-secondary">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-12 col-md-4 text-md-start">
                    <span class="fw-bold text-warning fs-5"><i class="bi bi-scissors me-2"></i>BarberShop</span>
                    <p class="small mb-0 mt-1">Mukammal ko'rinish va zamonaviy uslub markazi.</p>
                </div>
                <div class="col-12 col-md-4">
                    <button type="button" class="btn btn-outline-gold btn-sm me-2" data-bs-toggle="popover" data-bs-placement="top" data-bs-title="Ish vaqtimiz" data-bs-content="Har kuni soat 09:00 dan 23:00 gacha xizmatingizdamiz! (Juma — dam olish kuni)">
                        <i class="bi bi-clock-history me-1"></i>Ish vaqti
                    </button>
                    <a href="boglanish.php" class="btn btn-outline-light btn-sm" data-bs-toggle="tooltip" data-bs-placement="top" title="Manzil: Urgut tumani, Algar mahallasi, Shukrona ko'chasi, 282-uy">
                        <i class="bi bi-geo-alt-fill text-warning me-1"></i>Manzilimiz
                    </a>
                </div>
                <div class="col-12 col-md-4 text-md-end">
                    <a href="https://t.me/T_1516" target="_blank" class="btn btn-outline-warning btn-sm rounded-circle me-2" data-bs-toggle="tooltip" title="Telegram sahifamiz">
                        <i class="bi bi-telegram"></i>
                    </a>
                    <a href="https://www.instagram.com/t__ol1bov?obrf=MTkwNDhwNG81ZG8xZA==" target="_blank" class="btn btn-outline-warning btn-sm rounded-circle me-2" data-bs-toggle="tooltip" title="Instagram sahifamiz">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="mailto:yahyo0272@gmail.com" class="btn btn-outline-warning btn-sm rounded-circle" data-bs-toggle="tooltip" title="Email yuborish">
                        <i class="bi bi-envelope-fill"></i>
                    </a>
                </div>
            </div>
            <hr class="border-secondary my-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                <p class="mb-0">&copy; 2026 BarberShop. Barcha huquqlar himoyalangan.</p>
                <a href="#" class="text-warning text-decoration-none" data-bs-toggle="modal" data-bs-target="#ofertaModal">
                    <i class="bi bi-file-earmark-text me-1"></i>Ommaviy oferta shartlari
                </a>
            </div>
        </div>
    </footer>

    <!-- Ommaviy Oferta shartlari modali -->
    <div class="modal fade" id="ofertaModal" tabindex="-1" aria-labelledby="ofertaModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content bg-dark text-light border-warning">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-warning" id="ofertaModalLabel">
                        <i class="bi bi-file-earmark-check-fill me-2"></i>BarberShop — Ommaviy Oferta Shartlari
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Yopish"></button>
                </div>
                <div class="modal-body small">
                    <h6 class="text-warning fw-bold">1. Umumiy qoidalar</h6>
                    <p>Ushbu Ommaviy oferta <strong>BarberShop</strong> sartaroshxonasi veb-tizimi orqali ro‘yxatdan o‘tish va onlayn navbat band qilish tartibini belgilaydi. Foydalanuvchi ro‘yxatdan o‘tish yoki navbat olish tugmasini bosish orqali ushbu shartlarga to‘liq rozilik bildiradi.</p>

                    <h6 class="text-warning fw-bold">2. Navbatga yozilish va kelish tartibi</h6>
                    <ul>
                        <li>Mijoz belgilangan vaqtdan kamida <strong>10 daqiqa oldin</strong> salonga yetib kelishi tavsiya etiladi.</li>
                        <li>15 daqiqadan ortiq kechikilgan taqdirda, band qilingan navbat bekor qilinishi yoki keyingi bo‘sh vaqtga ko‘chirilishi mumkin.</li>
                        <li>Rejangiz o‘zgarsa, kamida 1 soat oldin telefon orqali xabar berishingiz so‘raladi.</li>
                    </ul>

                    <h6 class="text-warning fw-bold">3. Xizmatlar va to‘lov</h6>
                    <ul>
                        <li>Barcha xizmat narxlari saytning «Narxlar» bo‘limida so‘mda ko‘rsatilgan.</li>
                        <li>To‘lov xizmat ko‘rsatilgandan so‘ng naqd pul, Uzcard, Humo, Click yoki Payme orqali amalga oshiriladi.</li>
                    </ul>

                    <h6 class="text-warning fw-bold">4. Shaxsiy ma'lumotlar maxfiyligi</h6>
                    <ul>
                        <li>Ro‘yxatdan o‘tishda va navbat olishda kiritilgan ism, telefon raqami va parol faqat xizmat ko‘rsatish va aloqa uchun ishlatiladi.</li>
                        <li>Parollar bazada shifrlangan (hash) holda saqlanadi va uchinchi shaxslarga berilmaydi.</li>
                    </ul>

                    <h6 class="text-warning fw-bold">5. Aloqa ma'lumotlari</h6>
                    <p class="mb-0">Savollar va takliflar uchun telefon: <strong class="text-warning">+998 (91) 406-15-16</strong> | Manzil: Urgut tumani, Algar mahallasi, Shukrona ko‘chasi, 282-uy.</p>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-gold btn-sm px-4" data-bs-dismiss="modal">Tushunarli, yopish</button>
                </div>
            </div>
        </div>
    </div>

    <!-- 10-shart (Interaktivlik): Tepaga qaytish tugmasi -->
    <button type="button" id="scrollTopBtn" class="btn btn-gold rounded-circle shadow scroll-top-btn" title="Tepaga qaytish">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Interaktiv JS va AJAX skriptlari (10-shart va 11-shart) -->
    <script src="assets/app.js"></script>
</body>
</html>
