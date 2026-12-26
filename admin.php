<?php require 'config.php';
require 'partials.php';
admin_only();
$q = trim($_GET['q'] ?? '');
$ver = $_GET['verifikasi'] ?? '';
$where = [];
$types = '';
$params = [];
if ($q !== '') {
    $where[] = '(l.nama_barang LIKE ? OR p.nama LIKE ?)';
    $types = 'ss';
    $v = "%$q%";
    $params = [$v, $v];
}
if (in_array($ver, ['Belum', 'Terverifikasi', 'Ditolak'], true)) {
    $where[] = 'l.verifikasi=?';
    $types .= 's';
    $params[] = $ver;
}
$sql = 'SELECT l.*,p.nama AS pelapor_nama,k.nama_kategori FROM laporan_barang l JOIN pelapor p ON p.id_pelapor=l.id_pelapor JOIN kategori_barang k ON k.id=l.id_kategori' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY l.id_laporan DESC';
$st = $db->prepare($sql);
if ($types) $st->bind_param($types, ...$params);
$st->execute();
$rows = $st->get_result();
page_start('Panel Admin', 'admin'); ?>
<div class="page-heading">
    <div>
        <h1>Panel Admin</h1>
        <p>Verifikasi laporan, perbarui status, dan pantau aktivitas pengguna.</p>
    </div><a class="btn btn-primary" href="categories.php">Kelola Kategori</a>
</div>
<div class="stats">
    <div class="stat-card">
        <div class="stat-top">Menunggu verifikasi</div><strong><?= count_rows($db, "SELECT COUNT(*) FROM laporan_barang WHERE verifikasi='Belum'") ?></strong>
    </div>
    <div class="stat-card">
        <div class="stat-top">Terverifikasi</div><strong><?= count_rows($db, "SELECT COUNT(*) FROM laporan_barang WHERE verifikasi='Terverifikasi'") ?></strong>
    </div>
    <div class="stat-card">
        <div class="stat-top">Ditolak</div><strong><?= count_rows($db, "SELECT COUNT(*) FROM laporan_barang WHERE verifikasi='Ditolak'") ?></strong>
    </div>
    <div class="stat-card">
        <div class="stat-top">Pengguna terdaftar</div><strong><?= count_rows($db, 'SELECT COUNT(*) FROM pelapor') ?></strong>
    </div>
</div>
<div class="content-card">
    <div class="card-head">
        <h3>Kelola Laporan</h3>
    </div>
    <div class="card-body">
        <form class="toolbar"><input class="search" name="q" value="<?= e($q) ?>" placeholder="Cari barang atau nama pelapor"><select class="filter" name="verifikasi">
                <option value="">Semua verifikasi</option><?php foreach (['Belum', 'Terverifikasi', 'Ditolak'] as $v): ?><option <?= $ver === $v ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?>
            </select><button class="btn btn-primary">Filter</button></form>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Pelapor</th>
                    <th>Tipe</th>
                    <th>Kategori</th>
                    <th>Verifikasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody><?php if (!$rows->num_rows): ?><tr>
                        <td colspan="7" class="empty">Belum ada laporan.</td>
                    </tr><?php else: while ($r = $rows->fetch_assoc()): ?><tr>
                            <td><b><?= e($r['nama_barang']) ?></b></td>
                            <td><?= e($r['pelapor_nama']) ?></td>
                            <td><?= e($r['tipe']) ?></td>
                            <td><?= e($r['nama_kategori']) ?></td>
                            <td><?= status_badge($r['verifikasi']) ?></td>
                            <td><?= status_badge($r['status']) ?></td>
                            <td><a class="action" href="detail.php?id=<?= $r['id_laporan'] ?>">Periksa / Ubah</a></td>
                        </tr><?php endwhile;
                        endif; ?></tbody>
        </table>
    </div>
</div><?php page_end(); ?>