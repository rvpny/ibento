<?php
/** @var array|null $checkin_result */
/** @var string|null $checkin_error */
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">
                <h4 class="mb-3"><i class="bi bi-check-circle"></i> Check-in Tiket</h4>
                
                <?php if ($checkin_result): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i> Check-in berhasil!
                        <br>Kode: <?= htmlspecialchars($checkin_result['kode_tiket']) ?>
                        <br>Event: <?= htmlspecialchars($checkin_result['nama_event']) ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($checkin_error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($checkin_error) ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Kode Tiket</label>
                        <input type="text" name="kode_tiket" class="form-control form-control-lg" 
                               placeholder="TIK-XXXXXXXX" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle"></i> Proses Check-in
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>