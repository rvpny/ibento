<?php
global $konek;

// STATISTIK
$total_venue      = mysqli_fetch_assoc(mysqli_query($konek, "SELECT COUNT(*) as total FROM venue"))['total'];
$total_event      = mysqli_fetch_assoc(mysqli_query($konek, "SELECT COUNT(*) as total FROM event"))['total'];
$total_tiket      = mysqli_fetch_assoc(mysqli_query($konek, "SELECT COUNT(*) as total FROM tiket"))['total'];
$total_user       = mysqli_fetch_assoc(mysqli_query($konek, "SELECT COUNT(*) as total FROM users"))['total'];
$total_order      = mysqli_fetch_assoc(mysqli_query($konek, "SELECT COUNT(*) as total FROM orders"))['total'];
$total_pendapatan = mysqli_fetch_assoc(mysqli_query($konek, "SELECT SUM(total) as total FROM orders WHERE status='paid'"))['total'] ?? 0;

// ORDER TERBARU
$order_terbaru = mysqli_query($konek, "
    SELECT o.*, u.nama as nama_user, COUNT(od.id_detail) as total_tiket
    FROM orders o
    JOIN users u ON o.id_user = u.id_user
    LEFT JOIN order_detail od ON o.id_order = od.id_order
    GROUP BY o.id_order
    ORDER BY o.tanggal_order DESC
    LIMIT 5
");
?>
<style>
    :root {
        --primary: #6c3baa;
        --primary-dark: #5a2e95;
        --primary-light: #f0e8ff;
    }

    /* Card Statistik */
    .stat-card {
        border: none;
        border-radius: 1rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        background: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.1);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: #1e293b;
    }

    .stat-label {
        color: #64748b;
        font-size: 0.85rem;
        font-weight: 500;
        margin-top: 0.25rem;
    }

    .stat-icon {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .bg-primary-light {
        background: linear-gradient(135deg, #6c3baa, #9b5de5);
    }

    .bg-info-light {
        background: linear-gradient(135deg, #0ea5e9, #38bdf8);
    }

    .bg-warning-light {
        background: linear-gradient(135deg, #f59e0b, #fbbf24);
    }

    .bg-secondary-light {
        background: linear-gradient(135deg, #64748b, #94a3b8);
    }

    .bg-dark-light {
        background: linear-gradient(135deg, #1e293b, #334155);
    }

    .bg-success-light {
        background: linear-gradient(135deg, #10b981, #34d399);
    }

    /* Tabel */
    .card-table {
        border: none;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .table thead th {
        background: #f1f5f9;
        color: #1e293b;
        font-weight: 600;
        border-bottom-width: 1px;
    }

    .badge-pending {
        background: #fef3c7;
        color: #b45309;
    }

    .badge-paid {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-cancel {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* Footer */
    .footer-admin {
        background: #0f0a1e;
        color: white;
        padding: 1.5rem 0;
        margin-top: 3rem;
    }

    .footer-sub {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.85rem;
        margin-top: 0.4rem;
    }
</style>


<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</h4>
    <span class="text-muted">Selamat datang, <?= htmlspecialchars($_SESSION['user_nama']) ?></span>
</div>

<!-- Statistik Cards -->
<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 g-4 mb-5">
    <!-- Total Venue -->
    <div class="col">
        <div class="stat-card text-center p-3 h-100">
            <div class="stat-icon text-primary"><i class="bi bi-geo-alt-fill fs-1"></i></div>
            <div class="stat-number"><?= $total_venue ?></div>
            <div class="stat-label">Total Venue</div>
        </div>
    </div>
    <!-- Total Event -->
    <div class="col">
        <div class="stat-card text-center p-3 h-100">
            <div class="stat-icon text-info"><i class="bi bi-calendar-event-fill fs-1"></i></div>
            <div class="stat-number"><?= $total_event ?></div>
            <div class="stat-label">Total Event</div>
        </div>
    </div>
    <!-- Total Tiket -->
    <div class="col">
        <div class="stat-card text-center p-3 h-100">
            <div class="stat-icon text-warning"><i class="bi bi-ticket-perforated-fill fs-1"></i></div>
            <div class="stat-number"><?= $total_tiket ?></div>
            <div class="stat-label">Total Tiket</div>
        </div>
    </div>
    <!-- Total User -->
    <div class="col">
        <div class="stat-card text-center p-3 h-100">
            <div class="stat-icon text-secondary"><i class="bi bi-people-fill fs-1"></i></div>
            <div class="stat-number"><?= $total_user ?></div>
            <div class="stat-label">Total User</div>
        </div>
    </div>
    <!-- Total Order -->
    <div class="col">
        <div class="stat-card text-center p-3 h-100">
            <div class="stat-icon text-dark"><i class="bi bi-cart-fill fs-1"></i></div>
            <div class="stat-number"><?= $total_order ?></div>
            <div class="stat-label">Total Order</div>
        </div>
    </div>
    <!-- Pendapatan (dengan ukuran font lebih kecil) -->
    <div class="col">
        <div class="stat-card text-center p-3 h-100">
            <div class="stat-icon text-success"><i class="bi bi-currency-dollar fs-1"></i></div>
            <div class="stat-number" style="font-size: 1.1rem; word-break: break-word;">
                Rp <?= number_format($total_pendapatan, 0, ',', '.') ?>
            </div>
            <div class="stat-label">Pendapatan</div>
        </div>
    </div>
</div>

<!-- Order Terbaru -->
<div class="card-table card">
    <div class="card-header bg-white border-0 pt-3">
        <h5 class="mb-0"><i class="bi bi-clock-history me-1"></i> Order Terbaru</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Tanggal</th>
                        <th>Total Tiket</th>
                        <th>Total Bayar</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($o = mysqli_fetch_assoc($order_terbaru)): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($o['nama_user']) ?></td>
                            <td><?= date('d M Y H:i', strtotime($o['tanggal_order'])) ?></td>
                            <td><?= $o['total_tiket'] ?> tiket</td>
                            <td>Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge 
                                <?= $o['status'] == 'paid' ? 'badge-paid' : ($o['status'] == 'cancel' ? 'badge-cancel' : 'badge-pending') ?>">
                                    <?= ucfirst($o['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white border-0 text-end">
        <a href="<?= BASE ?>/admin/?page=laporan" class="btn btn-sm btn-outline-primary">Lihat Semua Laporan <i class="bi bi-arrow-right"></i></a>
    </div>
</div>