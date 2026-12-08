<?php
/** @var array|null $tiket_edit */
/** @var mysqli_result $tikets */
/** @var mysqli_result $events */
/** @var int $total_pages */
/** @var int $current_page */
/** @var string $current_search */

if (!isset($tiket_edit)) $tiket_edit = null;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-ticket me-2"></i>Manajemen Tiket</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tiketModal" onclick="resetTiketForm()">
        <i class="bi bi-plus-lg"></i> Tambah Tiket
    </button>
</div>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Tiket</th>
                        <th>Event</th>
                        <th>Harga</th>
                        <th>Kuota</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no = 1 + (($current_page - 1) * 10); while ($t = mysqli_fetch_assoc($tikets)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($t['nama_tiket']) ?></td>
                        <td><?= htmlspecialchars($t['nama_event']) ?></td>
                        <td>Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
                        <td><?= $t['kuota'] ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning" onclick="editTiket(<?= htmlspecialchars(json_encode($t)) ?>)">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                            <a href="javascript:void(0)"
                               onclick="confirmDelete('<?= BASE ?>/admin/?page=tiket&action=delete&id=<?= $t['id_tiket'] ?>', 'Yakin hapus tiket ini? Jika sudah ada yang membeli, tidak bisa dihapus.')"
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
<?php if ($total_pages > 1): ?>
<nav class="mt-3">
    <ul class="pagination justify-content-center">
        <li class="page-item <?= $current_page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=tiket&halaman=<?= $current_page-1 ?>&search=<?= urlencode($current_search) ?>">« Prev</a>
        </li>
        <?php for($i=1;$i<=$total_pages;$i++): ?>
        <li class="page-item <?= $i==$current_page ? 'active' : '' ?>">
            <a class="page-link" href="?page=tiket&halaman=<?= $i ?>&search=<?= urlencode($current_search) ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
            <a class="page-link" href="?page=tiket&halaman=<?= $current_page+1 ?>&search=<?= urlencode($current_search) ?>">Next »</a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<!-- MODAL FORM TIKET (sama seperti sebelumnya, tidak perlu diubah) -->
<div class="modal fade" id="tiketModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">
            <form method="POST" id="tiketForm">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="tiketModalTitle">Tambah Tiket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="tiket_id" id="tiket_id" value="">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Tiket</label>
                        <input type="text" name="nama_tiket" id="nama_tiket" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Event</label>
                        <select name="id_event" id="id_event" class="form-select" required>
                            <option value="">-- Pilih Event --</option>
                            <?php mysqli_data_seek($events, 0);
                            while ($e = mysqli_fetch_assoc($events)): ?>
                                <option value="<?= $e['id_event'] ?>"><?= htmlspecialchars($e['nama_event']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga</label>
                            <input type="number" name="harga" id="harga" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kuota</label>
                            <input type="number" name="kuota" id="kuota" class="form-control" min="1" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Tiket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetTiketForm() {
    document.getElementById('tiketForm').reset();
    document.getElementById('tiket_id').value = '';
    document.getElementById('tiketModalTitle').innerText = 'Tambah Tiket';
    document.getElementById('tiketForm').action = "<?= BASE ?>/admin/?page=tiket";
}
function editTiket(tiketData) {
    document.getElementById('tiket_id').value = tiketData.id_tiket;
    document.getElementById('nama_tiket').value = tiketData.nama_tiket;
    document.getElementById('id_event').value = tiketData.id_event;
    document.getElementById('harga').value = tiketData.harga;
    document.getElementById('kuota').value = tiketData.kuota;
    document.getElementById('tiketModalTitle').innerText = 'Edit Tiket';
    document.getElementById('tiketForm').action = "<?= BASE ?>/admin/?page=tiket&action=edit&id=" + tiketData.id_tiket;
    new bootstrap.Modal(document.getElementById('tiketModal')).show();
}
</script>