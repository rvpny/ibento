<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'config/konek.php';

// ambil event untuk ditampilkan (event hari ini dan yang akan datang, urut dari yang terdekat)
$events = mysqli_query($konek, "
    SELECT e.*, v.nama_venue
    FROM event e
    LEFT JOIN venue v ON e.id_venue = v.id_venue
    WHERE e.tanggal >= CURDATE()
    ORDER BY e.tanggal ASC
    LIMIT 6
");

$eventList = [];
if ($events) {
    while ($row = mysqli_fetch_assoc($events)) {
        $eventList[] = $row;
    }
}
$featuredEvent = $eventList[0] ?? null;

$toast = $_SESSION['toast'] ?? null;
unset($_SESSION['toast']);

$dashboardUrl = BASE . '/user/';
if (isset($_SESSION['user_role'])) {
    if ($_SESSION['user_role'] === 'admin') {
        $dashboardUrl = BASE . '/admin/';
    } elseif ($_SESSION['user_role'] === 'petugas') {
        $dashboardUrl = BASE . '/petugas/';
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ibento - Temukan Event Terbaik</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Crect width='24' height='24' rx='6' fill='%23130f26'/%3E%3Cg transform='translate(4,4)' fill='%23ffffff'%3E%3Cpath d='M0 4.5A1.5 1.5 0 0 1 1.5 3h13A1.5 1.5 0 0 1 16 4.5V6a.5.5 0 0 1-.5.5 1.5 1.5 0 0 0 0 3 .5.5 0 0 1 .5.5v1.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 11.5V10a.5.5 0 0 1 .5-.5 1.5 1.5 0 1 0 0-3A.5.5 0 0 1 0 6zm4-1a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 1 0v-1a.5.5 0 0 0-.5-.5m7 0a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 1 0v-1a.5.5 0 0 0-.5-.5m-7 3a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 1 0v-1a.5.5 0 0 0-.5-.5m7 0a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 1 0v-1a.5.5 0 0 0-.5-.5m-7 3a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 1 0v-1a.5.5 0 0 0-.5-.5m7 0a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 1 0v-1a.5.5 0 0 0-.5-.5'/%3E%3C/g%3E%3C/svg%3E">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/landing.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-landing fixed-top">
        <div class="container">
            <a class="navbar-brand brand-logo" href="#">
                <i class="bi bi-ticket-perforated-fill"></i> Ibento
            </a>

            <div class="ms-auto nav-right-group">
                <div class="nav-links-inline">
                    <a href="#beranda" class="active">Beranda</a>
                    <a href="#events">Event</a>
                    <a href="#keunggulan">Keunggulan</a>
                    <a href="#cara-pesan">Cara Pesan</a>
                    <a href="#faq">FAQ</a>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="text-white-50 small me-2 d-none d-md-inline">
                            <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['user_nama']) ?>
                        </span>
                        <a href="<?= $dashboardUrl ?>" class="btn btn-primary-custom btn-sm px-3 py-2">Dashboard</a>
                        <a href="<?= BASE ?>/logout.php" class="btn btn-ghost-light btn-sm px-3 py-2">Logout</a>
                    <?php else: ?>
                        <a href="<?= BASE ?>/login.php" class="btn btn-ghost-light btn-sm px-3 py-2">Masuk</a>
                        <a href="<?= BASE ?>/signup.php" class="btn btn-primary-custom btn-sm px-3 py-2">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero-section" id="beranda">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <span class="hero-badge">
                <span class="eq-bars" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                Now Live &bull; Konser, Festival &amp; Live Stage
            </span>

            <h1 class="hero-title">Rasakan Euforia<br><span class="accent">Setiap Panggung Live.</span></h1>

            <p class="hero-subtitle">
                Dari konser musik penuh energi, festival akhir pekan, sampai talkshow seru—amankan
                tiket resmimu dalam hitungan detik tanpa antre.
            </p>

            <form id="eventSearchForm" class="hero-pill-search">
                <div class="hero-pill-field">
                    <i class="bi bi-music-note-beamed"></i>
                    <input type="text" id="searchTitle" placeholder="Cari konser, festival, atau artis...">
                </div>
                <span class="hero-pill-divider"></span>
                <div class="hero-pill-field">
                    <i class="bi bi-geo-alt-fill"></i>
                    <input type="text" id="searchVenue" placeholder="Lokasi / venue...">
                </div>
                <button type="submit" class="btn btn-primary-custom px-4 py-2">
                    Cari Event <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>

            <div class="hero-vibe-tags">
                <a href="#events" class="hero-vibe-tag"><i class="bi bi-vinyl-fill me-1"></i>Konser Musik</a>
                <a href="#events" class="hero-vibe-tag"><i class="bi bi-stars me-1"></i>Festival</a>
                <a href="#events" class="hero-vibe-tag"><i class="bi bi-mic-fill me-1"></i>Live Stage</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?= BASE ?>/user/?page=event" class="hero-vibe-tag"><i class="bi bi-ticket-detailed me-1"></i>Semua Event</a>
                <?php else: ?>
                    <a href="<?= BASE ?>/signup.php" class="hero-vibe-tag"><i class="bi bi-person-plus-fill me-1"></i>Gabung Gratis</a>
                <?php endif; ?>
            </div>

            <div class="hero-passes">
                <div class="hero-pass-card">
                    <span class="hero-pass-icon"><i class="bi bi-music-note-list"></i></span>
                    <div>
                        <div class="hero-pass-num">500+</div>
                        <div class="hero-pass-label">Event &amp; Konser</div>
                    </div>
                </div>
                <div class="hero-pass-card">
                    <span class="hero-pass-icon"><i class="bi bi-ticket-perforated-fill"></i></span>
                    <div>
                        <div class="hero-pass-num">50K+</div>
                        <div class="hero-pass-label">Tiket Terjual</div>
                    </div>
                </div>
                <div class="hero-pass-card">
                    <span class="hero-pass-icon"><i class="bi bi-broadcast"></i></span>
                    <div>
                        <div class="hero-pass-num">100+</div>
                        <div class="hero-pass-label">Kota di Indonesia</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- EVENT LIST -->
    <section class="events-section" id="events">
        <div class="container">
            <div class="section-header-row">
                <div>
                    <span class="section-eyebrow">Jadwal Terbaru</span>
                    <h2>Event Mendatang</h2>
                    <p>Jangan sampai ketinggalan event seru pilihan di sekitar kamu</p>
                </div>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?= BASE ?>/user/?page=event" class="btn btn-outline-secondary rounded-pill px-3">
                        Semua Event <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>

            <?php if (count($eventList) > 0): ?>
                <div class="row g-4" id="eventGrid">
                    <?php foreach ($eventList as $e): ?>
                        <div class="col-lg-4 col-md-6 event-item"
                             data-title="<?= htmlspecialchars(strtolower($e['nama_event'])) ?>"
                             data-venue="<?= htmlspecialchars(strtolower($e['nama_venue'] ?? '')) ?>">
                            <div class="event-card">
                                <div class="event-card-img">
                                    <?php if ($e['poster_event']): ?>
                                        <img src="<?= BASE ?>/uploads/<?= htmlspecialchars($e['poster_event']) ?>" alt="<?= htmlspecialchars($e['nama_event']) ?>">
                                    <?php else: ?>
                                        <div class="event-card-no-img">
                                            <i class="bi bi-calendar-event"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="event-card-date">
                                        <span class="day"><?= date('d', strtotime($e['tanggal'])) ?></span>
                                        <span class="month"><?= date('M', strtotime($e['tanggal'])) ?></span>
                                    </div>
                                </div>
                                <div class="event-card-body">
                                    <h5><?= htmlspecialchars($e['nama_event']) ?></h5>
                                    <p class="event-meta">
                                        <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($e['nama_venue'] ?? '-') ?>
                                    </p>
                                    <p class="event-meta">
                                        <i class="bi bi-calendar"></i> <?= date('D, d M Y', strtotime($e['tanggal'])) ?>
                                    </p>
                                    <p class="event-meta mb-3">
                                        <i class="bi bi-clock"></i> <?= htmlspecialchars($e['jam_mulai']) ?> - <?= htmlspecialchars($e['jam_selesai']) ?>
                                    </p>
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <a href="<?= BASE ?>/user/?page=order&action=beli&id=<?= $e['id_event'] ?>" class="btn-pesan">
                                            Pesan Tiket <i class="bi bi-arrow-right"></i>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= BASE ?>/login.php" class="btn-pesan">
                                            Pesan Tiket <i class="bi bi-arrow-right"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div id="noFilterMatch" class="empty-events-box mt-3 d-none">
                    <div class="empty-events-icon"><i class="bi bi-search"></i></div>
                    <h5 class="fw-bold mb-1">Event tidak ditemukan</h5>
                    <p class="text-muted mb-3">Coba kata kunci lain atau reset pencarian.</p>
                    <button type="button" id="resetFilterBtn" class="btn btn-primary-custom px-4 py-2">Tampilkan Semua</button>
                </div>
            <?php else: ?>
                <div class="empty-events-box">
                    <div class="empty-events-icon"><i class="bi bi-calendar2-week"></i></div>
                    <h5 class="fw-bold mb-1">Belum ada event mendatang</h5>
                    <p class="text-muted mb-3">Event baru akan segera hadir. Daftar atau masuk untuk melihat riwayat & info terbaru.</p>
                    <a href="<?= isset($_SESSION['user_id']) ? BASE . '/user/?page=event' : BASE . '/signup.php' ?>" class="btn btn-primary-custom px-4 py-2">
                        <?= isset($_SESSION['user_id']) ? 'Buka Daftar Event' : 'Daftar Akun Gratis' ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="features-section" id="keunggulan">
        <div class="container">
            <div class="section-header-row">
                <div>
                    <span class="section-eyebrow">Kenapa Ibento</span>
                    <h2>Dirancang untuk Pengalaman Konser Tanpa Ribet</h2>
                    <p>Semua yang kamu butuhkan dari beli tiket sampai masuk ke area panggung</p>
                </div>
            </div>
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="feature-photo-box">
                        <img src="https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?w=900&auto=format&fit=crop" alt="Suasana konser musik live">
                        <div class="feature-photo-overlay">
                            <div class="feature-ticket-chip">
                                <span class="feature-ticket-qr"><i class="bi bi-qr-code"></i></span>
                                <div>
                                    <div class="fw-bold">Verified Digital Pass</div>
                                    <small class="text-white-50">Langsung aktif &amp; siap scan di gerbang venue</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="row g-4 h-100">
                        <div class="col-md-6">
                            <div class="feature-card is-highlight">
                                <span class="feature-icon"><i class="bi bi-qr-code-scan"></i></span>
                                <h5>E-Ticket QR Instan</h5>
                                <p>Tiket digital langsung terbit begitu pesanan dikonfirmasi, tersimpan rapi di akunmu.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card">
                                <span class="feature-icon"><i class="bi bi-lightning-charge-fill"></i></span>
                                <h5>Check-in Kilat</h5>
                                <p>Cukup tunjukkan kode tiket ke petugas di gerbang venue—tanpa cetak kertas lagi.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card">
                                <span class="feature-icon"><i class="bi bi-tags-fill"></i></span>
                                <h5>Voucher &amp; Promo</h5>
                                <p>Dapatkan potongan harga spesial dengan kode voucher resmi langsung saat checkout.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="feature-card">
                                <span class="feature-icon"><i class="bi bi-shield-check"></i></span>
                                <h5>Transaksi Aman</h5>
                                <p>Kuota tiket terpantau real-time sehingga pesananmu terjamin resmi dari penyelenggara.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="steps-section" id="cara-pesan">
        <div class="container">
            <div class="section-header-row">
                <div>
                    <span class="section-eyebrow">Simpel &amp; Cepat</span>
                    <h2>Cara Pesan Tiket di Ibento</h2>
                    <p>Cuma 3 langkah dari pilih acara sampai masuk ke venue</p>
                </div>
            </div>
            <div class="row g-4 steps-timeline">
                <div class="col-md-4">
                    <div class="step-stage-card">
                        <div class="step-stage-top">
                            <span class="step-num-pill">STEP 01</span>
                            <span class="step-stage-icon"><i class="bi bi-search"></i></span>
                        </div>
                        <h5>Pilih Event Favorit</h5>
                        <p>Cari konser, seminar, atau festival sesuai jadwal dan lokasi yang kamu inginkan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-stage-card">
                        <div class="step-stage-top">
                            <span class="step-num-pill">STEP 02</span>
                            <span class="step-stage-icon"><i class="bi bi-ticket-detailed-fill"></i></span>
                        </div>
                        <h5>Pesan &amp; Gunakan Voucher</h5>
                        <p>Tentukan jumlah tiket, masukkan kode promo jika ada, dan selesaikan pesanan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-stage-card">
                        <div class="step-stage-top">
                            <span class="step-num-pill">STEP 03</span>
                            <span class="step-stage-icon"><i class="bi bi-qr-code-scan"></i></span>
                        </div>
                        <h5>E-Ticket Siap Scan</h5>
                        <p>Tiket digital langsung muncul di akunmu dan siap di-scan petugas saat hari-H.</p>
                    </div>
                </div>
            </div>

            <div class="step-preview-strip">
                <div class="d-flex align-items-center gap-3">
                    <img class="step-preview-thumb" src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=400&auto=format&fit=crop" alt="Panggung konser malam">
                    <div>
                        <div class="fw-bold">Sudah siap datang ke konser berikutnya?</div>
                        <small class="text-white-50">Buat akun gratis dalam 30 detik dan mulai pesan tiket pertamamu.</small>
                    </div>
                </div>
                <a href="<?= isset($_SESSION['user_id']) ? BASE . '/user/?page=event' : BASE . '/signup.php' ?>" class="btn btn-primary-custom px-4 py-2">
                    <?= isset($_SESSION['user_id']) ? 'Pilih Event Sekarang' : 'Mulai Pesan Tiket' ?> <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- FAQ & CTA -->
    <section class="faq-section" id="faq">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-5">
                    <span class="section-eyebrow">Butuh Bantuan?</span>
                    <h2 class="fw-bold mb-2">Pertanyaan yang Sering Ditanyakan</h2>
                    <p class="text-muted mb-0">Masih bingung soal pemesanan tiket, voucher, atau check-in di hari-H? Cek jawaban singkatnya di sini.</p>
                </div>
                <div class="col-lg-7">
                    <div class="accordion faq-accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                                    Bagaimana cara mendapatkan e-ticket setelah memesan?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Setelah pesanan selesai diproses, e-ticket otomatis muncul di menu <strong>Tiket Saya</strong> pada dashboard akunmu dan siap dipakai saat acara.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                    Apakah saya bisa memakai kode voucher promo?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Bisa! Masukkan kode voucher yang masih aktif pada halaman pemesanan untuk langsung memotong total harga tiketmu.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                    Bagaimana proses check-in saat datang ke venue?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Tunjukkan kode tiket digitalmu di pintu masuk. Petugas akan memverifikasi tiket secara langsung sehingga kamu bisa langsung masuk ke area acara.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                    Apakah harus daftar akun dulu sebelum beli tiket?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Ya, pendaftaran akun gratis dan cuma butuh beberapa detik agar semua riwayat pesanan dan e-ticket tersimpan aman di satu tempat.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cta-band">
                <div>
                    <h3>Siap Nonton Panggung Berikutnya?</h3>
                    <p>Daftar sekarang dan amankan tiket event favoritmu sebelum kehabisan.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?= isset($_SESSION['user_id']) ? BASE . '/user/?page=event' : BASE . '/signup.php' ?>" class="btn btn-light rounded-pill px-4 py-2 fw-bold">
                        <?= isset($_SESSION['user_id']) ? 'Jelajahi Event' : 'Daftar Gratis' ?> <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="#events" class="btn btn-ghost-light px-4 py-2">Lihat Jadwal</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="brand-logo">
                        <i class="bi bi-ticket-perforated-fill"></i> Ibento
                    </div>
                    <p class="footer-sub">
                        Platform pemesanan tiket konser, festival, dan live stage terpercaya di Indonesia.
                        Cepat, resmi, dan langsung siap scan di venue.
                    </p>
                    <div class="footer-socials" aria-label="Media sosial Ibento">
                        <a href="#beranda" class="footer-social-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#beranda" class="footer-social-btn" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                        <a href="#beranda" class="footer-social-btn" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                        <a href="#beranda" class="footer-social-btn" aria-label="Twitter X"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="footer-heading">Jelajahi</h6>
                    <ul class="footer-list">
                        <li><a href="#beranda">Beranda</a></li>
                        <li><a href="#events">Event Mendatang</a></li>
                        <li><a href="#keunggulan">Keunggulan</a></li>
                        <li><a href="#cara-pesan">Cara Pesan</a></li>
                        <li><a href="#faq">FAQ</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="footer-heading">Akun</h6>
                    <ul class="footer-list">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a href="<?= $dashboardUrl ?>">Dashboard</a></li>
                            <li><a href="<?= BASE ?>/user/?page=event">Semua Event</a></li>
                            <li><a href="<?= BASE ?>/logout.php">Logout</a></li>
                        <?php else: ?>
                            <li><a href="<?= BASE ?>/login.php">Masuk</a></li>
                            <li><a href="<?= BASE ?>/signup.php">Daftar Gratis</a></li>
                            <li><a href="#events">Cari Tiket</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="col-lg-4">
                    <h6 class="footer-heading">Bantuan &amp; Layanan</h6>
                    <ul class="footer-list">
                        <li class="footer-contact-item"><i class="bi bi-envelope-fill"></i> support@ibento.id</li>
                        <li class="footer-contact-item"><i class="bi bi-clock-fill"></i> Layanan Pelanggan 09.00 &ndash; 22.00 WIB</li>
                        <li class="footer-contact-item"><i class="bi bi-geo-alt-fill"></i> Yogyakarta, Indonesia</li>
                    </ul>
                    <div class="footer-badges">
                        <span class="footer-badge-pill"><i class="bi bi-qr-code-scan"></i> E-Ticket QR</span>
                        <span class="footer-badge-pill"><i class="bi bi-shield-check"></i> Tiket Resmi</span>
                        <span class="footer-badge-pill"><i class="bi bi-lightning-charge-fill"></i> Verifikasi Kilat</span>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <span>&copy; 2026 Ibento. All rights reserved.</span>
                <span>Dibuat untuk penikmat musik &amp; event Indonesia</span>
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
        <div id="liveToast" class="toast border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="3500">
            <div class="toast-header">
                <i class="bi bi-bell-fill me-2"></i>
                <strong class="me-auto">Notifikasi</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
            <div class="toast-body"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($toast && isset($toast['message'])): ?>
    <script>
        (function () {
            const toastEl = document.getElementById('liveToast');
            const toastBody = toastEl.querySelector('.toast-body');
            toastBody.textContent = <?= json_encode($toast['message']) ?>;
            toastEl.classList.add('bg-<?= ($toast['type'] ?? 'success') === 'success' ? 'success' : 'danger' ?>', 'text-white');
            new bootstrap.Toast(toastEl, { autohide: true, delay: 3500 }).show();
        })();
    </script>
    <?php endif; ?>
    <script>
        // Navbar scroll effect & active underline sync
        const navbar = document.querySelector('.navbar-landing');
        const navLinks = document.querySelectorAll('.nav-links-inline a');
        const sections = Array.from(navLinks)
            .map((a) => document.querySelector(a.getAttribute('href')))
            .filter(Boolean);

        function setActiveNav(id) {
            navLinks.forEach((a) => {
                a.classList.toggle('active', a.getAttribute('href') === '#' + id);
            });
        }

        function updateNavOnScroll() {
            if (window.scrollY > 40) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            const scrollPos = window.scrollY + 140;
            if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 40 && sections.length) {
                setActiveNav(sections[sections.length - 1].id);
                return;
            }
            for (let i = sections.length - 1; i >= 0; i--) {
                if (scrollPos >= sections[i].offsetTop) {
                    setActiveNav(sections[i].id);
                    break;
                }
            }
        }

        navLinks.forEach((a) => {
            a.addEventListener('click', () => {
                const targetId = (a.getAttribute('href') || '').replace('#', '');
                if (targetId) setActiveNav(targetId);
            });
        });

        window.addEventListener('scroll', updateNavOnScroll, { passive: true });
        updateNavOnScroll();

        // Client-side event filter from floating search bar
        const form = document.getElementById('eventSearchForm');
        const titleInput = document.getElementById('searchTitle');
        const venueInput = document.getElementById('searchVenue');
        const items = document.querySelectorAll('.event-item');
        const emptyBox = document.getElementById('noFilterMatch');
        const resetBtn = document.getElementById('resetFilterBtn');

        function applyFilter(scrollToEvents) {
            const qTitle = (titleInput?.value || '').trim().toLowerCase();
            const qVenue = (venueInput?.value || '').trim().toLowerCase();
            let visible = 0;

            items.forEach((el) => {
                const matchTitle = !qTitle || (el.dataset.title || '').includes(qTitle);
                const matchVenue = !qVenue || (el.dataset.venue || '').includes(qVenue);
                const show = matchTitle && matchVenue;
                el.classList.toggle('d-none', !show);
                if (show) visible++;
            });

            if (emptyBox) emptyBox.classList.toggle('d-none', visible > 0);
            if (scrollToEvents) {
                document.getElementById('events')?.scrollIntoView({ behavior: 'smooth' });
            }
        }

        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                applyFilter(true);
            });
            titleInput?.addEventListener('input', () => applyFilter(false));
            venueInput?.addEventListener('input', () => applyFilter(false));
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                if (titleInput) titleInput.value = '';
                if (venueInput) venueInput.value = '';
                applyFilter(false);
            });
        }
    </script>
</body>

</html>
