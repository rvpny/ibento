<?php

/** @var array|null $event_edit */
/** @var mysqli_result $events */
/** @var mysqli_result $venues */
/** @var int $total_pages */
/** @var int $current_page */
/** @var string $current_search */

if (!isset($event_edit)) $event_edit = null;
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-calendar-event me-2"></i>Manajemen Event</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#eventModal" onclick="resetEventForm()">
        <i class="bi bi-plus-lg"></i> Tambah Event
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Poster</th>
                        <th>Nama Event</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Venue</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($e = mysqli_fetch_assoc($events)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <?php if ($e['poster_event']): ?>
                                    <img src="<?= BASE ?>/uploads/<?= $e['poster_event'] ?>" style="height:45px; width:45px; object-fit:cover; border-radius:8px;">
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars($e['nama_event']) ?></td>
                            <td><?= date('d M Y', strtotime($e['tanggal'])) ?></td>
                            <td><?= $e['jam_mulai'] ?> – <?= $e['jam_selesai'] ?></td>
                            <td><?= htmlspecialchars($e['nama_venue']) ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-warning" onclick="editEvent(<?= htmlspecialchars(json_encode($e)) ?>)">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                <a href="javascript:void(0)"
                                    onclick="confirmDelete('<?= BASE ?>/admin/?page=event&action=delete&id=<?= $e['id_event'] ?>', 'Yakin hapus event ini? Tiket yang sudah dipesan tidak akan terpengaruh, namun event tidak dapat dihapus jika masih ada tiket terjual.')"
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
            <a class="page-link" href="<?= BASE ?>/admin/?page=event&search=<?= urlencode($current_search) ?>&halaman=<?= $current_page-1 ?>">Prev</a>
        </li>
        <?php for($i=1;$i<=$total_pages;$i++): ?>
        <li class="page-item <?= $i==$current_page?'active':'' ?>">
            <a class="page-link" href="<?= BASE ?>/admin/?page=event&search=<?= urlencode($current_search) ?>&halaman=<?= $i ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= $current_page >= $total_pages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= BASE ?>/admin/?page=event&search=<?= urlencode($current_search) ?>&halaman=<?= $current_page+1 ?>">Next</a>
        </li>
    </ul>
</nav>
<?php endif; ?>

<!-- MODAL FORM EVENT -->
<div class="modal fade" id="eventModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4">
            <form method="POST" enctype="multipart/form-data" id="eventForm">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="eventModalTitle">Tambah Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="event_id" id="event_id" value="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Event</label>
                            <input type="text" name="nama_event" id="nama_event" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Jam Mulai</label>
                            <input type="time" name="jam_mulai" id="jam_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Jam Selesai</label>
                            <input type="time" name="jam_selesai" id="jam_selesai" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Venue</label>
                            <select name="id_venue" id="id_venue" class="form-select" required>
                                <option value="">-- Pilih Venue --</option>
                                <?php mysqli_data_seek($venues, 0);
                                while ($v = mysqli_fetch_assoc($venues)): ?>
                                    <option value="<?= $v['id_venue'] ?>"><?= htmlspecialchars($v['nama_venue']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Poster Event</label>
                            <input type="file" name="poster_event" id="poster_event" class="form-control" accept="image/*">
                            <div id="posterPreview" class="mt-2"></div>
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti poster</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="submitBtn">Simpan Event</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function resetEventForm() {
        document.getElementById('eventForm').reset();
        document.getElementById('event_id').value = '';
        document.getElementById('eventModalTitle').innerText = 'Tambah Event';
        document.getElementById('posterPreview').innerHTML = '';
        document.getElementById('eventForm').action = "<?= BASE ?>/admin/?page=event";
    }

    function editEvent(eventData) {
        document.getElementById('event_id').value = eventData.id_event;
        document.getElementById('nama_event').value = eventData.nama_event;
        document.getElementById('deskripsi').value = eventData.deskripsi || '';
        document.getElementById('tanggal').value = eventData.tanggal;
        document.getElementById('jam_mulai').value = eventData.jam_mulai;
        document.getElementById('jam_selesai').value = eventData.jam_selesai;
        document.getElementById('id_venue').value = eventData.id_venue;
        document.getElementById('eventModalTitle').innerText = 'Edit Event';
        let previewDiv = document.getElementById('posterPreview');
        if (eventData.poster_event) {
            previewDiv.innerHTML = `<img src="<?= BASE ?>/uploads/${eventData.poster_event}" style="height:60px; border-radius:8px;"> <span class="text-muted">Poster saat ini</span>`;
        } else {
            previewDiv.innerHTML = '';
        }
        document.getElementById('eventForm').action = "<?= BASE ?>/admin/?page=event&action=edit&id=" + eventData.id_event;
        new bootstrap.Modal(document.getElementById('eventModal')).show();
    }
</script>