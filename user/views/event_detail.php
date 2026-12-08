<?php if (!$event): ?>
    <div class="alert alert-danger">Event tidak ditemukan.</div>
<?php else: ?>
    <div class="row">
        <div class="col-md-5 mb-4">
            <div class="event-detail-img" style="height: 300px; background: #f3f0ff; border-radius: 1rem; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                <?php if (!empty($event['poster_event']) && file_exists($_SERVER['DOCUMENT_ROOT'] . BASE . '/uploads/' . $event['poster_event'])): ?>
                    <img src="<?= BASE ?>/uploads/<?= $event['poster_event'] ?>"
                        alt="<?= htmlspecialchars($event['nama_event']) ?>"
                        style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <div class="default-img">
                        <i class="bi bi-calendar-event"></i>
                        <span>No Poster</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-7">
            <h2><?= htmlspecialchars($event['nama_event']) ?></h2>
            <p class="text-muted">
                <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($event['nama_venue']) ?> |
                <i class="bi bi-calendar"></i> <?= date('d M Y', strtotime($event['tanggal'])) ?> |
                <i class="bi bi-clock"></i> <?= $event['jam_mulai'] ?> - <?= $event['jam_selesai'] ?>
            </p>
            <p><?= nl2br(htmlspecialchars($event['deskripsi'] ?? '')) ?></p>

            <h5 class="mt-4">Pilih Tiket</h5>
            <?php if ($event_has_started): ?>
                <div class="alert alert-warning">
                    <i class="bi bi-clock-history"></i> Event sudah dimulai, tidak dapat memesan tiket.
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        let qtyInputs = document.querySelectorAll('input[name="qty[]"]');
                        qtyInputs.forEach(input => input.disabled = true);
                        let submitBtn = document.querySelector('button[type="submit"]');
                        if (submitBtn) submitBtn.disabled = true;
                    });
                </script>
            <?php endif; ?>

            <form method="POST" action="<?= BASE ?>/user/?page=cart&action=add">
                <input type="hidden" name="id_event" value="<?= $event['id_event'] ?>">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Tiket</th>
                                <th>Harga</th>
                                <th>Kuota</th>
                                <th>Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($tikets && mysqli_num_rows($tikets) > 0): ?>
                                <?php while ($t = mysqli_fetch_assoc($tikets)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($t['nama_tiket']) ?>
                                            <input type="hidden" name="id_tiket[]" value="<?= $t['id_tiket'] ?>">
                                        </td>
                                        <td>Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
                                        <td><?= $t['kuota'] ?></td>
                                        <td>
                                            <input type="number" name="qty[]" value="0" min="0" max="<?= $t['kuota'] ?>"
                                                class="form-control" style="width: 90px;">
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada tiket untuk event ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary" <?= $event_has_started ? 'disabled' : '' ?>>
                        <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                    </button>
                    <a href="<?= BASE ?>/user/?page=event" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <style>
        .default-img {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #6c3baa, #9b5de5);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .default-img i {
            font-size: 3rem;
        }

        .default-img span {
            font-size: 0.8rem;
            margin-top: 0.5rem;
            opacity: 0.8;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        input:disabled {
            background-color: #e9ecef;
            cursor: not-allowed;
        }
    </style>
<?php endif; ?>