<?php
/** @var mysqli_result|null $tikets_user */
if (!isset($tikets_user)) $tikets_user = null;
?>

<div class="page-header">
    <h4>Tiket Saya</h4>
    <p>Semua tiket yang kamu miliki</p>
</div>

<?php if (!$tikets_user || mysqli_num_rows($tikets_user) === 0): ?>
    <div class="alert alert-info">
        Belum ada tiket. <a href="<?= BASE ?>/user/?page=event">Pesan sekarang!</a>
    </div>
<?php else: ?>
    <div class="row g-4">
    <?php while ($t = mysqli_fetch_assoc($tikets_user)): ?>
        <div class="col-lg-4 col-md-6">
            <div class="tiket-card">
                <div class="tiket-card-header">
                    <h6 class="mb-1"><?= htmlspecialchars($t['nama_event']) ?></h6>
                    <small>
                        <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($t['nama_venue']) ?>
                    </small>
                    <div class="mt-1">
                        <small>
                            <i class="bi bi-calendar3"></i>
                            <?= date('d M Y', strtotime($t['tanggal'])) ?>
                            &nbsp;
                            <i class="bi bi-clock"></i>
                            <?= $t['jam_mulai'] ?> - <?= $t['jam_selesai'] ?>
                        </small>
                    </div>
                </div>
                <div class="tiket-card-body">
                    <p class="mb-1 fw-600"><?= htmlspecialchars($t['nama_tiket']) ?></p>
                    <p class="text-muted mb-2" style="font-size:0.85rem">
                        Rp <?= number_format($t['harga'], 0, ',', '.') ?>
                    </p>
                    <div class="kode-tiket"><?= htmlspecialchars($t['kode_tiket']) ?></div>
                    <?php if ($t['status_checkin'] === 'sudah'): ?>
                        <div class="badge bg-success w-100 py-2">
                            <i class="bi bi-check-circle"></i>
                            Sudah Check-in —
                            <?= date('d M Y H:i', strtotime($t['waktu_checkin'])) ?>
                        </div>
                    <?php else: ?>
                        <div class="badge bg-warning text-dark w-100 py-2">
                            <i class="bi bi-hourglass-split"></i> Belum Check-in
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
<?php endif; ?>