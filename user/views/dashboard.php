<?php

/** @var mysqli $konek */
/** @var int $total_order */
/** @var int $total_tiket */
/** @var mysqli_result $upcoming_events */
/** @var mysqli_result $recent_orders */
/** @var string $page */
/** @var string $action */
/** @var string|null $id */

// Fallback jika variable tidak terdefinisi (untuk keamanan)
if (!isset($total_order)) $total_order = 0;
if (!isset($total_tiket)) $total_tiket = 0;
if (!isset($upcoming_events)) $upcoming_events = null;
if (!isset($recent_orders)) $recent_orders = null;
?>

<div class="dashboard-header mb-4">
    <h3 class="fw-bold">Halo, <?= htmlspecialchars($_SESSION['user_nama']) ?> 👋</h3>
    <p class="text-muted">Selamat datang di dashboard Ibento. Kelola tiket dan pantau pesananmu di sini.</p>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-bag-check"></i></div>
            <div class="stat-value"><?= $total_order ?></div>
            <div class="stat-label">Total Pesanan</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-ticket-perforated"></i></div>
            <div class="stat-value"><?= $total_tiket ?></div>
            <div class="stat-label">Tiket Dibeli</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
            <div class="stat-value"><?= $upcoming_events ? mysqli_num_rows($upcoming_events) : 0 ?></div>
            <div class="stat-label">Event Mendatang</div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 pb-2">
                <h5 class="fw-bold mb-0"><i class="bi bi-calendar-event me-2"></i>Event Mendatang Yang Kamu Ikuti</h5>
            </div>
            <div class="card-body">
                <?php if ($upcoming_events && mysqli_num_rows($upcoming_events) > 0): ?>
                    <div class="row g-3">
                        <?php while ($e = mysqli_fetch_assoc($upcoming_events)): ?>
                            <div class="col-md-6">
                                <div class="upcoming-card">
                                    <div class="upcoming-date">
                                        <span class="day"><?= date('d', strtotime($e['tanggal'])) ?></span>
                                        <span class="month"><?= date('M', strtotime($e['tanggal'])) ?></span>
                                    </div>
                                    <div class="upcoming-detail">
                                        <h6><?= htmlspecialchars($e['nama_event']) ?></h6>
                                        <p><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($e['nama_venue']) ?></p>
                                        <p class="event-meta">
                                            <i class="bi bi-calendar"></i> <?= date('D, d M Y', strtotime($e['tanggal'])) ?>
                                        </p>
                                        <p><i class="bi bi-clock"></i> <?= $e['jam_mulai'] ?> - <?= $e['jam_selesai'] ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Belum ada event yang kamu ikuti. <a href="<?= BASE ?>/user/?page=event">Pesan tiket</a> sekarang!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-5 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 pt-3 pb-2">
                <h5 class="fw-bold mb-0"><i class="bi bi-receipt me-2"></i>Pesanan Terbaru</h5>
            </div>
            <div class="card-body p-0">
                <?php if ($recent_orders && mysqli_num_rows($recent_orders) > 0): ?>
                    <div class="list-group list-group-flush">
                        <?php while ($o = mysqli_fetch_assoc($recent_orders)): ?>
                            <div class="list-group-item border-0 py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">#<?= $o['id_order'] ?></small>
                                        <div class="fw-semibold"><?= date('d M Y', strtotime($o['tanggal_order'])) ?></div>
                                        <small><?= $o['total_tiket'] ?> tiket</small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge <?= $o['status'] === 'paid' ? 'bg-success' : ($o['status'] === 'pending' ? 'bg-warning' : 'bg-secondary') ?>">
                                            <?= ucfirst($o['status']) ?>
                                        </span>
                                        <div class="fw-bold mt-1">Rp <?= number_format($o['total'], 0, ',', '.') ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <div class="card-footer bg-white border-0 text-center">
                        <a href="<?= BASE ?>/user/?page=order" class="btn btn-sm btn-outline-primary">Lihat Semua Pesanan →</a>
                    </div>
                <?php else: ?>
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-inbox fs-1"></i>
                        <p class="mt-2">Belum ada pesanan. <a href="<?= BASE ?>/user/?page=event">Mulai pesan</a></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        text-align: center;
        transition: transform 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        font-size: 2.5rem;
        color: #6c3baa;
        margin-bottom: 0.75rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: #1a1a2e;
    }

    .stat-label {
        color: #888;
        font-size: 0.85rem;
        margin-top: 0.25rem;
    }

    .upcoming-card {
        display: flex;
        gap: 1rem;
        background: #f8f9fa;
        border-radius: 12px;
        padding: 0.75rem;
        align-items: center;
    }

    .upcoming-date {
        background: white;
        border-radius: 12px;
        padding: 0.5rem;
        min-width: 55px;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .upcoming-date .day {
        font-size: 1.2rem;
        font-weight: 800;
        color: #6c3baa;
        line-height: 1;
    }

    .upcoming-date .month {
        font-size: 0.7rem;
        font-weight: 600;
        color: #888;
    }

    .upcoming-detail h6 {
        margin-bottom: 0.25rem;
        font-weight: 700;
    }

    .upcoming-detail p {
        margin-bottom: 0;
        font-size: 0.75rem;
        color: #666;
    }
</style>