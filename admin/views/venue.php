<?php 
/** @var mysqli_result $venues */
/** @var int $total_pages */
/** @var int $current_page */
/** @var string $current_search */
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Manajemen Venue</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#venueModal" onclick="resetForm()">
        <i class="bi bi-plus-lg"></i> Tambah Venue
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Venue</th>
                        <th>Alamat</th>
                        <th>Kapasitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php $no=1; while($v = mysqli_fetch_assoc($venues)): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($v['nama_venue']) ?></td>
                        <td><?= htmlspecialchars($v['alamat']) ?></td>
                        <td><?= $v['kapasitas'] ?>人</td>
                        <td>
                            <button class="btn btn-sm btn-outline-warning" onclick="editVenue(<?= htmlspecialchars(json_encode($v)) ?>)">Edit</button>
                            <a href="javascript:void(0)" 
   onclick="confirmDelete('<?= BASE ?>/admin/?page=venue&action=delete&id=<?= $v['id_venue']?>', 'Yakin hapus venue ini? Event yang sudah dijadwalkan di venue ini tidak akan terhapus, namun tidak bisa diedit atau dipindahkan ke venue lain.')"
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
            <a class="page-link" href="<?= BASE ?>/admin/?page=venue&search=<?= urlencode($current_search) ?>&halaman=<?= $current_page-1 ?>">Prev</a>
        </li>
        <?php for($i=1;$i<=$total_pages;$i++): ?>
        <li class="page-item <?= $i==$current_page?'active':'' ?>">
            <a class="page-link" href="<?= BASE ?>/admin/?page=venue&search=<?= urlencode($current_search) ?>&halaman=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= BASE ?>/admin/?page=venue&search=<?= urlencode($current_search) ?>&halaman=<?= $current_page+1 ?>">Next</a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<!-- Modal -->
<div class="modal fade" id="venueModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" id="venueForm">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="modalTitle">Tambah Venue</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="venue_id" id="venue_id">
                    <div class="mb-3">
                        <label class="form-label">Nama Venue</label>
                        <input type="text" name="nama" id="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" id="alamat" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kapasitas</label>
                        <input type="number" name="kapasitas" id="kapasitas" class="form-control" required>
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
function resetForm() {
    document.getElementById('venueForm').reset();
    document.getElementById('venue_id').value = '';
    document.getElementById('modalTitle').innerText = 'Tambah Venue';
    document.getElementById('venueForm').action = "<?= BASE ?>/admin/?page=venue";
}
function editVenue(v) {
    document.getElementById('venue_id').value = v.id_venue;
    document.getElementById('nama').value = v.nama_venue;
    document.getElementById('alamat').value = v.alamat;
    document.getElementById('kapasitas').value = v.kapasitas;
    document.getElementById('modalTitle').innerText = 'Edit Venue';
    document.getElementById('venueForm').action = "<?= BASE ?>/admin/?page=venue&action=edit&id=" + v.id_venue;
    new bootstrap.Modal(document.getElementById('venueModal')).show();
}
</script>