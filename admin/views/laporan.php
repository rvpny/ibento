<?php
/** @var mysqli_result|null $transaksi */
/** @var mysqli_result|null $tiket_terjual */
/** @var string $tgl_dari */
/** @var string $tgl_sampai */
/** @var int $total_order */
/** @var int $total_pendapatan */
/** @var int $total_attendee */

if (!isset($transaksi)) $transaksi = null;
if (!isset($tiket_terjual)) $tiket_terjual = null;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-bar-chart-steps me-2"></i>Laporan Transaksi</h4>
</div>

<!-- Statistik Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white text-center border-0 shadow-sm">
            <div class="card-body py-3">
                <i class="bi bi-cart-check fs-1"></i>
                <h3 class="mt-2 mb-0"><?= $total_order ?></h3>
                <p class="mb-0 small">Total Order</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white text-center border-0 shadow-sm">
            <div class="card-body py-3">
                <i class="bi bi-graph-up fs-1"></i>
                <h3 class="mt-2 mb-0">Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
                <p class="mb-0 small">Total Pendapatan (Paid)</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark text-center border-0 shadow-sm">
            <div class="card-body py-3">
                <i class="bi bi-check-circle fs-1"></i>
                <h3 class="mt-2 mb-0"><?= $total_attendee ?></h3>
                <p class="mb-0 small">Sudah Check-in</p>
            </div>
        </div>
    </div>
</div>

<!-- Filter Tanggal -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body">
        <form method="GET" action="<?= BASE ?>/admin/" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="laporan">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="<?= $tgl_dari ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="<?= $tgl_sampai ?>">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
            </div>
            <div class="col-md-2">
                <a href="<?= BASE ?>/admin/?page=laporan" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Transaksi -->
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-white border-0 pt-3">
        <h5 class="mb-0"><i class="bi bi-table me-1"></i> Data Transaksi</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>User</th>
                        <th>Total Tiket</th>
                        <th>Voucher</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $grand_total = 0;
                $rows = [];
                if ($transaksi) {
                    while ($t = mysqli_fetch_assoc($transaksi)) {
                        $rows[] = $t;
                        if ($t['status'] === 'paid') $grand_total += $t['total'];
                    }
                }
                foreach ($rows as $t):
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d M Y H:i', strtotime($t['tanggal_order'])) ?></td>
                        <td><?= htmlspecialchars($t['nama_user']) ?></td>
                        <td><?= $t['total_tiket'] ?> tiket</td>
                        <td><?= $t['kode_voucher'] ? '<span class="badge bg-secondary">' . $t['kode_voucher'] . '</span>' : '-' ?></td>
                        <td class="fw-semibold">Rp <?= number_format($t['total'], 0, ',', '.') ?></td>
                        <td>
                            <form method="POST" class="d-flex gap-1">
                                <input type="hidden" name="id_order" value="<?= $t['id_order'] ?>">
                                <input type="hidden" name="update_status" value="1">
                                <select name="status" class="form-select form-select-sm" style="width: auto;">
                                    <option value="pending" <?= $t['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="paid" <?= $t['status'] === 'paid' ? 'selected' : '' ?>>Paid</option>
                                    <option value="cancel" <?= $t['status'] === 'cancel' ? 'selected' : '' ?>>Cancel</option>
                                </select>
                                <button class="btn btn-sm btn-primary"><i class="bi bi-check-lg"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="7" class="text-center text-muted">Tidak ada data transaksi.</td></tr>
                <?php endif; ?>
                </tbody>
                <?php if (!empty($rows)): ?>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="5" class="text-end">Total Pendapatan (Paid):</th>
                        <th class="fw-bold">Rp <?= number_format($grand_total, 0, ',', '.') ?></th>
                        <th></th>
                    </tr>
                </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<!-- Tiket Terjual per Event -->
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-0 pt-3">
        <h5 class="mb-0"><i class="bi bi-ticket-perforated me-1"></i> Tiket Terjual per Event</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Event</th>
                        <th>Nama Tiket</th>
                        <th>Total Terjual</th>
                        <th>Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1;
                if ($tiket_terjual && mysqli_num_rows($tiket_terjual) > 0):
                    while ($t = mysqli_fetch_assoc($tiket_terjual)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($t['nama_event']) ?></td>
                        <td><?= htmlspecialchars($t['nama_tiket']) ?></td>
                        <td><?= $t['total_terjual'] ?> tiket</td>
                        <td>Rp <?= number_format($t['total_pendapatan'], 0, ',', '.') ?></td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data penjualan tiket.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>