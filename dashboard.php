<?php require 'config.php';
require 'partials.php';
logged();
$u = user();
$admin = $u['role'] === 'admin';
$total = count_rows($db, 'SELECT COUNT(*) FROM laporan_barang');
$hilang = count_rows($db, "SELECT COUNT(*) FROM laporan_barang WHERE tipe='Hilang'");
$ditemukan = count_rows($db, "SELECT COUNT(*) FROM laporan_barang WHERE tipe='Ditemukan'");
$selesai = count_rows($db, "SELECT COUNT(*) FROM laporan_barang WHERE status IN ('Selesai','Cocok/Ditemukan')");
$sql = "SELECT l.*,k.nama_kategori,p.nama AS pelapor_nama FROM laporan_barang l JOIN kategori_barang k ON k.id=l.id_kategori JOIN pelapor p ON p.id_pelapor=l.id_pelapor";
if (!$admin) $sql .= " WHERE l.id_pelapor=" . (int)$u['id_pelapor'] . " OR l.verifikasi='Terverifikasi'";
$sql .= " ORDER BY l.id_laporan DESC LIMIT 7";
$rows = $db->query($sql);
page_start('Dashboard', 'dashboard'); ?>
<div class="page-heading">
    <div>
        <h1>Dashboard</h1>
        <p>Ringkasan aktivitas laporan barang di lingkungan kampus.</p>
    </div><a class="btn btn-primary" href="report_form.php">＋ Buat Laporan</a>
</div>
<div class="stats">
    <div class="stat-card">
        <div class="stat-top">Total Laporan <span class="stat-icon">▤</span></div><strong><?= $total ?></strong><small>Seluruh laporan terdaftar</small>
    </div>
    <div class="stat-card">
        <div class="stat-top">Barang Hilang <span class="stat-icon">⌕</span></div><strong><?= $hilang ?></strong><small>Laporan kehilangan</small>
    </div>
    <div class="stat-card">
        <div class="stat-top">Barang Ditemukan <span class="stat-icon">✓</span></div><strong><?= $ditemukan ?></strong><small>Laporan penemuan</small>
    </div>
    <div class="stat-card">
        <div class="stat-top">Selesai <span class="stat-icon">★</span></div><strong><?= $selesai ?></strong><small>Laporan terselesaikan</small>
    </div>
</div>
<div class="content-card">
    <div class="card-head">
        <h3>Laporan Terbaru</h3><a href="reports.php">Lihat semua →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Tipe</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody><?php if (!$rows->num_rows): ?><tr>
                        <td colspan="6" class="empty">Belum ada laporan yang dapat ditampilkan.</td>
                    </tr><?php else: while ($r = $rows->fetch_assoc()): ?><tr>
                            <td><b><?= e($r['nama_barang']) ?></b><br><small class="muted"><?= e($r['tanggal']) ?></small></td>
                            <td><?= e($r['tipe']) ?></td>
                            <td><?= e($r['nama_kategori']) ?></td>
                            <td><?= e($r['lokasi']) ?></td>
                            <td><?= status_badge($r['status']) ?></td>
                            <td><a class="action" href="detail.php?id=<?= $r['id_laporan'] ?>">Lihat</a></td>
                        </tr><?php endwhile;
                        endif; ?></tbody>
        </table>
    </div>
</div>
<?php if ($admin): ?><div class="content-card">
        <div class="card-head">
            <h3>Area Admin</h3><a href="admin.php">Buka panel admin →</a>
        </div>
        <div class="card-body muted">Kelola verifikasi laporan, status penyelesaian, data kategori, dan rekap laporan.</div>
    </div><?php endif;
        page_end(); ?>