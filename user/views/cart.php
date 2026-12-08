<?php
/** @var mysqli $konek */
?>
<h4 class="mb-3">Keranjang Belanja</h4>

<?php if (empty($_SESSION['cart'])): ?>
    <div class="alert alert-info">Keranjang kosong. <a href="<?= BASE ?>/user/?page=event">Lihat event</a></div>
<?php else:
    $total = 0;
    // Ambil kuota terbaru dari database untuk setiap tiket di cart
    $cart_items = [];
    foreach ($_SESSION['cart'] as $id_tiket => $item) {
        $stmt = mysqli_prepare($konek, "SELECT kuota FROM tiket WHERE id_tiket = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_tiket);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $tiket = mysqli_fetch_assoc($result);
        $max_qty = $tiket ? $tiket['kuota'] : 0;
        // Jika kuota 0, hapus dari cart
        if ($max_qty <= 0) {
            unset($_SESSION['cart'][$id_tiket]);
            continue;
        }
        $item['max_qty'] = $max_qty;
        $cart_items[$id_tiket] = $item;
    }
    $_SESSION['cart'] = $cart_items;
    if (empty($_SESSION['cart'])) {
        echo '<div class="alert alert-info">Keranjang kosong. <a href="'.BASE.'/user/?page=event">Lihat event</a></div>';
        return;
    }
    ?>
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <form method="POST">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Event</th>
                                <th>Tiket</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($_SESSION['cart'] as $id_tiket => $item):
                            $subtotal = $item['harga'] * $item['qty'];
                            $total += $subtotal;
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($item['nama_event']) ?></td>
                                <td><?= htmlspecialchars($item['nama_tiket']) ?></td>
                                <td>Rp <?= number_format($item['harga'],0,',','.') ?></td>
                                <td>
                                    <input type="number" name="qty[<?= $id_tiket ?>]" 
                                           value="<?= $item['qty'] ?>" 
                                           min="1" max="<?= $item['max_qty'] ?>" 
                                           style="width: 80px" class="form-control form-control-sm">
                                </td>
                                <td class="subtotal">Rp <?= number_format($subtotal,0,',','.') ?></td>
                                <td>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#confirmRemoveModal" data-id="<?= $id_tiket ?>">
                                Hapus
                            </button>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th id="totalHarga">Rp <?= number_format($total,0,',','.') ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="d-flex justify-content-between p-3">
                    <button type="submit" name="update_cart" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-repeat"></i> Update Keranjang
                    </button>
                    <a href="<?= BASE ?>/user/?page=event" class="btn btn-outline-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Event Lain
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Voucher -->
    <div class="card mt-3 border-0 shadow-sm">
        <div class="card-body">
            <h6 class="mb-2"><i class="bi bi-ticket-perforated"></i> Kode Voucher</h6>
            <?php if (isset($_SESSION['cart_voucher'])): ?>
                <div class="alert alert-success py-2">
                    <i class="bi bi-check-circle"></i> Voucher: <strong><?= $_SESSION['cart_voucher']['kode'] ?></strong> 
                    (potongan Rp <?= number_format($_SESSION['cart_voucher']['potongan'],0,',','.') ?>)
                    <a href="<?= BASE ?>/user/?page=cart&remove_voucher=1" class="btn btn-sm btn-link text-danger float-end">Hapus</a>
                </div>
                <?php $total -= $_SESSION['cart_voucher']['potongan']; $total = max(0,$total); ?>
            <?php else: ?>
                <form method="POST" class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="kode_voucher" class="form-control" placeholder="Masukkan kode voucher">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="apply_voucher" class="btn btn-outline-primary w-100">Pakai</button>
                    </div>
                    <?php if (isset($_SESSION['cart_voucher_error'])): ?>
                        <div class="col-12">
                            <small class="text-danger"><?= $_SESSION['cart_voucher_error']; unset($_SESSION['cart_voucher_error']); ?></small>
                        </div>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Checkout -->
    <div class="mt-4 p-3 bg-light rounded-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Total Setelah Voucher</h5>
            <span class="text-muted">*Harga sudah termasuk potongan</span>
        </div>
        <div>
            <h3 class="text-success mb-0">Rp <?= number_format($total,0,',','.') ?></h3>
            <form method="POST" class="mt-2">
                <button type="submit" name="checkout" class="btn btn-success btn-lg px-4">
                    <i class="bi bi-cart-check"></i> Checkout Sekarang
                </button>
            </form>
        </div>
    </div>
<?php endif; ?>


<!-- Modal Konfirmasi Hapus Item -->
<div class="modal fade" id="confirmRemoveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus item ini dari keranjang?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="confirmRemoveBtn" class="btn btn-danger">Hapus</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Set link hapus saat modal ditampilkan
    var removeModal = document.getElementById('confirmRemoveModal');
    removeModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var idTiket = button.getAttribute('data-id');
        var confirmBtn = removeModal.querySelector('#confirmRemoveBtn');
        confirmBtn.href = '<?= BASE ?>/user/?page=cart&action=remove&id=' + idTiket;
    });
</script>