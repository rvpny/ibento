<?php
/** @var mysqli_result|null $list_event */
/** @var mysqli_result|null $attendees */
/** @var string|null $id_event_filter */
?>
<h4 class="mb-3"><i class="bi bi-people"></i> Daftar Attendee</h4>

<!-- Filter Event -->
<div class="card shadow-sm border-0 rounded-4 mb-3">
    <div class="card-body">
        <form method="GET" action="<?= BASE ?>/petugas/">
            <input type="hidden" name="page" value="attendee">
            <div class="row g-2 align-items-end">
                <div class="col-md-8">
                    <label class="form-label">Filter Event</label>
                    <select name="id_event" class="form-select">
                        <option value="">-- Semua Event --</option>
                        <?php if ($list_event): ?>
                            <?php while ($e = mysqli_fetch_assoc($list_event)): ?>
                                <option value="<?= $e['id_event'] ?>" <?= $id_event_filter == $e['id_event'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($e['nama_event']) ?>
                                </option>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Daftar Attendee -->
<?php if ($attendees && mysqli_num_rows($attendees) > 0): ?>
    <?php
    $total = mysqli_num_rows($attendees);
    $sudah = 0;
    $rows = [];
    while ($a = mysqli_fetch_assoc($attendees)) {
        if ($a['status_checkin'] === 'sudah') $sudah++;
        $rows[] = $a;
    }
    $belum = $total - $sudah;
    ?>
    <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="card bg-primary text-white text-center"><div class="card-body"><h3><?= $total ?></h3><p>Total Tiket</p></div></div></div>
        <div class="col-md-4"><div class="card bg-success text-white text-center"><div class="card-body"><h3><?= $sudah ?></h3><p>Sudah Check-in</p></div></div></div>
        <div class="col-md-4"><div class="card bg-warning text-dark text-center"><div class="card-body"><h3><?= $belum ?></h3><p>Belum Check-in</p></div></div></div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>#</th><th>User</th><th>Tiket</th><th>Kode Tiket</th><th>Status</th><th>Waktu Check-in</th></tr>
                    </thead>
                    <tbody>
                    <?php $no=1; foreach($rows as $a): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($a['nama_user']) ?></td>
                            <td><?= htmlspecialchars($a['nama_tiket']) ?></td>
                            <td class="font-monospace"><?= htmlspecialchars($a['kode_tiket']) ?></td>
                            <td><?= $a['status_checkin']=='sudah' ? '<span class="badge bg-success">Sudah</span>' : '<span class="badge bg-warning text-dark">Belum</span>' ?></td>
                            <td><?= $a['waktu_checkin'] ? date('d M Y H:i', strtotime($a['waktu_checkin'])) : '-' ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php elseif ($id_event_filter): ?>
    <div class="alert alert-info">Tidak ada attendee untuk event ini.</div>
<?php endif; ?>