<?php
/** @var array|null $voucher_edit */
/** @var mysqli_result $vouchers */
/** @var int $total_pages */
/** @var int $current_page */

if (!isset($voucher_edit)) $voucher_edit = null;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-tag me-2"></i>Manajemen Voucher</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#voucherModal" onclick="resetVoucherForm()">
        <i class="bi bi-plus-lg"></i> Tambah Voucher
    </button>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Kode Voucher</th>
                        <th>Potongan</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1; while ($v = mysqli_fetch_assoc($vouchers)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($v['kode_voucher']) ?></span></td>
                        <td>Rp <?= number_format($v['potongan'], 0, ',', '.') ?></td>
                        <td><?= $v['kuota'] ?>人</td>
                        <td>
                            <span class="badge <?= $v['status'] === 'aktif' ? 'bg-success' : 'bg-danger' ?>">
                                <?= ucfirst($v['status']) ?>
                            </span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning" onclick="editVoucher(<?= htmlspecialchars(json_encode($v)) ?>)">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <a href="javascript:void(0)" 
                               onclick="confirmDelete('<?= BASE ?>/admin/?page=voucher&action=delete&id=<?= $v['id_voucher'] ?>', 'Yakin hapus voucher ini? Data yang terkait akan hilang.')"
                               class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash3"></i> Hapus
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<?php if (isset($total_pages) && $total_pages > 1): ?>
<nav class="mt-4">
    <ul class="pagination justify-content-center">
        <li class="page-item <?= $current_page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=voucher&halaman=<?= $current_page-1 ?>">Prev</a>
        </li>
        <?php for($i=1;$i<=$total_pages;$i++): ?>
        <li class="page-item <?= $i==$current_page ? 'active' : '' ?>">
            <a class="page-link" href="?page=voucher&halaman=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=voucher&halaman=<?= $current_page+1 ?>">Next</a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<!-- Modal Form Voucher -->
<div class="modal fade" id="voucherModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <form method="POST" id="voucherForm">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="voucherModalTitle">Tambah Voucher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="voucher_id" id="voucher_id" value="">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Voucher</label>
                        <input type="text" name="kode_voucher" id="kode_voucher" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Potongan (Rp)</label>
                        <input type="number" name="potongan" id="potongan" class="form-control" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kuota</label>
                        <input type="number" name="kuota" id="kuota" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetVoucherForm() {
    document.getElementById('voucherForm').reset();
    document.getElementById('voucher_id').value = '';
    document.getElementById('voucherModalTitle').innerText = 'Tambah Voucher';
    document.getElementById('voucherForm').action = "<?= BASE ?>/admin/?page=voucher";
}
function editVoucher(v) {
    document.getElementById('voucher_id').value = v.id_voucher;
    document.getElementById('kode_voucher').value = v.kode_voucher;
    document.getElementById('potongan').value = v.potongan;
    document.getElementById('kuota').value = v.kuota;
    document.getElementById('status').value = v.status;
    document.getElementById('voucherModalTitle').innerText = 'Edit Voucher';
    document.getElementById('voucherForm').action = "<?= BASE ?>/admin/?page=voucher&action=edit&id=" + v.id_voucher;
    new bootstrap.Modal(document.getElementById('voucherModal')).show();
}
</script>