<?php

/** @var mysqli $konek */
/** @var array|null $event */
/** @var mysqli_result|null $tikets */
/** @var mysqli_result|null $orders */
/** @var string|null $order_error */
/** @var array|null $order_sukses */
/** @var string $action */

if (!isset($event)) $event = null;
if (!isset($tikets)) $tikets = null;
if (!isset($orders)) $orders = null;
if (!isset($order_error)) $order_error = null;
if (!isset($order_sukses)) $order_sukses = null;
?>

<?php if ($action === 'sukses' && $order_sukses): ?>
    <!-- SUKSES -->
    <div class="text-center py-5">
        <h1>🎉</h1>
        <h4>Order Berhasil!</h4>
        <p class="text-muted">Total pembayaran: <strong>Rp <?= number_format($order_sukses['total'], 0, ',', '.') ?></strong></p>
        <p class="text-muted">Status: <span class="badge bg-warning"><?= $order_sukses['status'] ?></span></p>
        <a href="<?= BASE ?>/user/?page=tiket" class="btn btn-primary">🎫 Lihat Tiket Saya</a>
        <a href="<?= BASE ?>/user/?page=event" class="btn btn-secondary">📅 Kembali ke Event</a>
    </div>

<?php elseif ($action === 'beli' && $event): ?>
    <!-- FORM ORDER -->
    <h4 class="mb-1">🛒 Pesan Tiket</h4>
    <p class="text-muted mb-4">
        <?= htmlspecialchars($event['nama_event']) ?> —
        <?= date('d M Y', strtotime($event['tanggal'])) ?> |
        <?= $event['jam_mulai'] ?> – <?= $event['jam_selesai'] ?> |
        📍 <?= htmlspecialchars($event['nama_venue']) ?>
    </p>

    <?php if ($order_error): ?>
        <div class="alert alert-danger"><?= $order_error ?></div>
    <?php endif; ?>

    <form id="orderForm" method="POST" action="<?= BASE ?>/user/?page=order&action=checkout">
        <input type="hidden" name="id_event" value="<?= $event['id_event'] ?>">

        <div class="card mb-3">
            <div class="card-body">
                <h6 class="mb-3">Pilih Tiket</h6>
                <table class="table table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Tiket</th>
                            <th>Harga</th>
                            <th>Kuota</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0;
                        while ($t = mysqli_fetch_assoc($tikets)): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($t['nama_tiket']) ?>
                                    <input type="hidden" name="tiket_id[]" value="<?= $t['id_tiket'] ?>">
                                </td>
                                <td>Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
                                <td><?= $t['kuota'] ?></td>
                                <td>
                                    <input type="number" name="qty[]" value="<?= ($i === 0 && (int)$t['kuota'] > 0) ? 1 : 0 ?>" min="0"
                                        max="<?= $t['kuota'] ?>"
                                        class="form-control qty-input"
                                        data-harga="<?= $t['harga'] ?>"
                                        style="width:80px">
                                </td>
                                <td class="subtotal-cell">Rp 0</td>
                            </tr>
                        <?php $i++;
                        endwhile; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">Total:</th>
                            <th id="total-harga">Rp 0</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <h6>Kode Voucher (opsional)</h6>
                <div class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="kode_voucher" class="form-control"
                            placeholder="Masukkan kode voucher">
                    </div>
                </div>
            </div>
        </div>

        <div id="minTicketAlert" class="alert alert-danger d-none" role="alert">
            Minimal harus ada 1 tiket yang dipesan!
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary btn-lg">✅ Konfirmasi Order</button>
            <button type="submit" formaction="<?= BASE ?>/user/?page=cart&action=add" class="btn btn-outline-primary btn-lg">🛒 Masukkan Keranjang</button>
            <a href="<?= BASE ?>/user/?page=event" class="btn btn-secondary btn-lg">Batal</a>
        </div>
    </form>

<?php else: ?>

    <h4 class="mb-3">🛒 Riwayat Pembelian</h4>

    <?php if (!$orders || mysqli_num_rows($orders) === 0): ?>
        <div class="alert alert-info">Belum ada pesanan. <a href="<?= BASE ?>/user/?page=event">Pesan sekarang!</a></div>
    <?php else: ?>
        <?php while ($o = mysqli_fetch_assoc($orders)): ?>
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>
                        🛒 Order #<?= $o['id_order'] ?> —
                        <?= date('d M Y H:i', strtotime($o['tanggal_order'])) ?>
                    </span>
                    <span class="badge 
                        <?= $o['status'] === 'paid' ? 'bg-success' : ($o['status'] === 'cancel' ? 'bg-danger' : 'bg-warning') ?> fs-6">
                        <?= $o['status'] ?>
                    </span>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-bordered mb-2">
                        <thead class="table-light">
                            <tr>
                                <th>Tiket</th>
                                <th>Event</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $id_order = $o['id_order'];
                            $details  = mysqli_query($konek, "
                            SELECT od.*, t.nama_tiket, e.nama_event
                            FROM order_detail od
                            JOIN tiket t ON od.id_tiket = t.id_tiket
                            JOIN event e ON t.id_event = e.id_event
                            WHERE od.id_order = $id_order
                        ");
                            while ($d = mysqli_fetch_assoc($details)):
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($d['nama_tiket']) ?></td>
                                    <td><?= htmlspecialchars($d['nama_event']) ?></td>
                                    <td><?= $d['qty'] ?></td>
                                    <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                    <div class="text-end">
                        <?php if ($o['kode_voucher'] ?? null): ?>
                            <small class="text-muted me-3">Voucher: <span class="badge bg-secondary"><?= $o['kode_voucher'] ?></span></small>
                        <?php endif; ?>
                        <strong>Total: Rp <?= number_format($o['total'], 0, ',', '.') ?></strong>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
<?php endif; ?>

<!-- Script hitung otomatis & validasi minimal 1 tiket -->
<script>
    function recalcOrderTotals() {
        let total = 0;
        let totalQty = 0;
        document.querySelectorAll('.qty-input').forEach(input => {
            const harga = parseInt(input.dataset.harga) || 0;
            const qty = Math.max(0, parseInt(input.value) || 0);
            const subtotal = harga * qty;
            const row = input.closest('tr');
            if (row) {
                row.querySelector('.subtotal-cell').textContent =
                    'Rp ' + subtotal.toLocaleString('id-ID');
            }
            total += subtotal;
            totalQty += qty;
        });
        const totalEl = document.getElementById('total-harga');
        if (totalEl) {
            totalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
        const alertEl = document.getElementById('minTicketAlert');
        if (alertEl && totalQty >= 1) {
            alertEl.classList.add('d-none');
        }
        return totalQty;
    }

    document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('input', recalcOrderTotals);
    });
    recalcOrderTotals();

    const orderForm = document.getElementById('orderForm');
    if (orderForm) {
        orderForm.addEventListener('submit', function(e) {
            if (recalcOrderTotals() < 1) {
                e.preventDefault();
                const alertEl = document.getElementById('minTicketAlert');
                if (alertEl) alertEl.classList.remove('d-none');
                const firstInput = document.querySelector('.qty-input');
                if (firstInput) firstInput.focus();
            }
        });
    }
</script>