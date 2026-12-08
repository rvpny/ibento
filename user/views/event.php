<?php

/** @var mysqli_result $events */
/** @var int $total_pages */
/** @var int $current_page */
/** @var string $current_search */
/** @var string $current_filter */

// Fallback jika variabel tidak terdefinisi
if (!isset($events)) $events = null;
if (!isset($total_pages)) $total_pages = 1;
if (!isset($current_page)) $current_page = 1;
if (!isset($current_search)) $current_search = '';
if (!isset($current_filter)) $current_filter = 'upcoming';
?>

<div class="event-header mb-4">
    <h3 class="fw-bold">Daftar Event</h3>
    <p>Temukan event seru di sekitarmu</p>
</div>

<!-- Form Search & Filter -->
<form method="GET" action="<?= BASE ?>/user/" class="mb-4">
    <input type="hidden" name="page" value="event">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Cari event atau venue..." value="<?= htmlspecialchars($current_search) ?>">
        </div>
        <div class="col-md-3">
            <select name="filter" class="form-select">
                <option value="upcoming" <?= $current_filter === 'upcoming' ? 'selected' : '' ?>>Akan Datang</option>
                <option value="today" <?= $current_filter === 'today' ? 'selected' : '' ?>>Hari Ini</option>
                <option value="past" <?= $current_filter === 'past' ? 'selected' : '' ?>>Sudah Lewat</option>
                <option value="all" <?= $current_filter === 'all' ? 'selected' : '' ?>>Semua Event</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search"></i> Filter</button>
        </div>
        <?php if (!empty($current_search) || $current_filter !== 'upcoming'): ?>
            <div class="col-md-2">
                <a href="<?= BASE ?>/user/?page=event" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        <?php endif; ?>
    </div>
</form>
<div class="row g-4">
    <?php if (mysqli_num_rows($events) > 0): ?>
        <?php while ($e = mysqli_fetch_assoc($events)): ?>
            <?php $is_started = is_event_started($e['tanggal'], $e['jam_mulai']); ?>
            <div class="col-md-6 col-lg-4">
                <div class="event-card h-100">
                    <div class="event-card-img">
                        <?php if (!empty($e['poster_event']) && file_exists($_SERVER['DOCUMENT_ROOT'] . BASE . '/uploads/' . $e['poster_event'])): ?>
                            <img src="<?= BASE ?>/uploads/<?= $e['poster_event'] ?>" alt="<?= htmlspecialchars($e['nama_event']) ?>">
                        <?php else: ?>
                            <div class="default-img">
                                <i class="bi bi-calendar-event fs-1"></i>
                                <span>No Image</span>
                            </div>
                        <?php endif; ?>
                        <div class="event-card-date">
                            <span class="day"><?= date('d', strtotime($e['tanggal'])) ?></span>
                            <span class="month"><?= date('M', strtotime($e['tanggal'])) ?></span>
                        </div>
                    </div>
                    <div class="event-card-body">
                        <h5><?= htmlspecialchars($e['nama_event']) ?></h5>
                        <p class="event-meta"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($e['nama_venue']) ?></p>
                        <p class="event-meta"><i class="bi bi-clock"></i> <?= $e['jam_mulai'] ?> - <?= $e['jam_selesai'] ?></p>
                        <?php
                        $tersedia = $e['total_tiket_tersedia'] ?? 0;
                        if (strtotime($e['tanggal']) < strtotime(date('Y-m-d'))): ?>
                            <button class="btn-pesan w-100 disabled" disabled>Event Telah Lewat</button>
                        <?php elseif ($tersedia == 0): ?>
                            <button class="btn-pesan w-100 disabled" disabled>Tiket Tidak Tersedia</button>
                        <?php elseif ($is_started): ?>
                            <button class="btn-pesan w-100 disabled" disabled>Event Telah Dimulai</button>
                        <?php else: ?>
                            <a href="<?= BASE ?>/user/?page=event_detail&id=<?= $e['id_event'] ?>" class="btn-pesan w-100">Lihat Detail</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <i class="bi bi-emoji-frown fs-1 text-muted"></i>
            <p class="mt-2">Event tidak ditemukan.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
    <nav class="mt-5">
        <ul class="pagination justify-content-center">
            <?php if ($current_page > 1): ?>
                <li class="page-item"><a class="page-link" href="<?= BASE ?>/user/?page=event&search=<?= urlencode($current_search) ?>&filter=<?= $current_filter ?>&halaman=<?= $current_page - 1 ?>">« Prev</a></li>
            <?php else: ?>
                <li class="page-item disabled"><span class="page-link">« Prev</span></li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= $i == $current_page ? 'active' : '' ?>">
                    <a class="page-link" href="<?= BASE ?>/user/?page=event&search=<?= urlencode($current_search) ?>&filter=<?= $current_filter ?>&halaman=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($current_page < $total_pages): ?>
                <li class="page-item"><a class="page-link" href="<?= BASE ?>/user/?page=event&search=<?= urlencode($current_search) ?>&filter=<?= $current_filter ?>&halaman=<?= $current_page + 1 ?>">Next »</a></li>
            <?php else: ?>
                <li class="page-item disabled"><span class="page-link">Next »</span></li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<style>
    .default-img {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #6c3baa, #9b5de5);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: white;
    }

    .default-img i {
        font-size: 3rem;
    }

    .default-img span {
        font-size: 0.8rem;
        margin-top: 0.5rem;
        opacity: 0.8;
    }

    .btn-pesan.disabled {
        background: #e9ecef;
        color: #adb5bd;
        cursor: not-allowed;
        pointer-events: none;
    }
</style>