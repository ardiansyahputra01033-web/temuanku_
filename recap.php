<?php require 'config.php';
require 'partials.php';
logged();
$u = user();
$admin = $u['role'] === 'admin';
$start = $_GET['mulai'] ?? date('Y-m-01');
$end = $_GET['akhir'] ?? date('Y-m-d');
if (!$admin) {
    $scope = ' AND id_pelapor=' . (int)$u['id_pelapor'];
} else $scope = '';
$base = " FROM laporan_barang WHERE tanggal BETWEEN ? AND ?" . $scope;
$st = $db->prepare("SELECT COUNT(*)" . $base);
$st->bind_param('ss', $start, $end);
$st->execute();
$total = (int)$st->get_result()->fetch_row()[0];
$st->close();
$st = $db->prepare("SELECT tipe,COUNT(*) jumlah" . $base . " GROUP BY tipe");
$st->bind_param('ss', $start, $end);
$st->execute();
$bytype = $st->get_result();
$st->close();
$st = $db->prepare("SELECT status,COUNT(*) jumlah" . $base . " GROUP BY status");
$st->bind_param('ss', $start, $end);
$st->execute();
$bystatus = $st->get_result();
$st->close();
$sql = "SELECT l.*,k.nama_kategori,p.nama AS pelapor_nama FROM laporan_barang l JOIN kategori_barang k ON k.id=l.id_kategori JOIN pelapor p ON p.id_pelapor=l.id_pelapor WHERE l.tanggal BETWEEN ? AND ?" . ($admin ? '' : ' AND l.id_pelapor=' . (int)$u['id_pelapor']) . " ORDER BY l.tanggal DESC";
$st = $db->prepare($sql);
$st->bind_param('ss', $start, $end);
$st->execute();
$rows = $st->get_result();
page_start('Rekap Laporan', 'recap'); ?>
<div class="page-heading">
    <div>
        <h1>Rekap Laporan</h1>
        <p>Ringkasan laporan hilang/ditemukan dan status penyelesaian berdasarkan periode.</p>
    </div><button class="btn btn-primary" onclick="window.print()">Cetak Rekap</button>
</div>
<div class="content-card">
    <div class="card-body">
        <form class="toolbar">
            <div class="field"><label>Dari tanggal</label><input type="date" name="mulai" value="<?= e($start) ?>"></div>
            <div class="field"><label>Sampai tanggal</label><input type="date" name="akhir" value="<?= e($end) ?>"></div><button class="btn btn-primary" style="align-self:end">Tampilkan Rekap</button>
        </form>
        <div class="recap-grid">
            <div class="recap-box"><small>Total laporan periode ini</small><strong><?= $total ?></strong></div><?php while ($r = $bytype->fetch_assoc()): ?><div class="recap-box"><small>Barang <?= e($r['tipe']) ?></small><strong><?= $r['jumlah'] ?></strong></div><?php endwhile; ?>
        </div>
        <hr class="divider">
        <h3>Rekap Status</h3>
        <div class="recap-grid"><?php while ($r = $bystatus->fetch_assoc()): ?><div class="recap-box"><small><?= e($r['status']) ?></small><strong><?= $r['jumlah'] ?></strong></div><?php endwhile; ?></div>
    </div>
</div>
<div class="content-card">
    <div class="card-head">
        <h3>Daftar laporan periode terpilih</h3><span class="muted"><?= e($start) ?> s.d. <?= e($end) ?></span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama barang</th>
                    <th>Tipe</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody><?php if (!$rows->num_rows): ?><tr>
                        <td colspan="6" class="empty">Tidak ada laporan pada periode ini.</td>
                    </tr><?php else: while ($r = $rows->fetch_assoc()): ?><tr>
                            <td><?= e($r['nama_barang']) ?></td>
                            <td><?= e($r['tipe']) ?></td>
                            <td><?= e($r['nama_kategori']) ?></td>
                            <td><?= e($r['tanggal']) ?></td>
                            <td><?= e($r['lokasi']) ?></td>
                            <td><?= status_badge($r['status']) ?></td>
                        </tr><?php endwhile;
                        endif; ?></tbody>
        </table>
    </div>
</div><?php page_end(); ?>