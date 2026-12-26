<?php require 'config.php';
logged();
$id = (int)($_GET['id'] ?? 0);
$u = user();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['delete_id'] = $id;
}
if (!$id) go('reports.php');
$st = $db->prepare('SELECT id_pelapor FROM laporan_barang WHERE id_laporan=?');
$st->bind_param('i', $id);
$st->execute();
$r = $st->get_result()->fetch_assoc();
$st->close();
if (!$r) go('reports.php');
if ($u['role'] !== 'admin' && (int)$r['id_pelapor'] !== (int)$u['id_pelapor']) exit('Tidak memiliki hak akses.');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = $db->prepare('DELETE FROM laporan_barang WHERE id_laporan=?');
    $st->bind_param('i', $id);
    $st->execute();
    $st->close();
    flash('success', 'Laporan berhasil dihapus.');
    go('reports.php');
}
require 'partials.php';
page_start('Hapus Laporan', 'reports'); ?>
<div class="content-card">
    <div class="card-body">
        <h3>Konfirmasi Hapus</h3>
        <p>Apakah kamu yakin ingin menghapus laporan ini? Tindakan ini tidak dapat dibatalkan.</p>
        <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><button class="btn btn-danger">Ya, Hapus</button> <a class="btn btn-light" href="reports.php">Batal</a></form>
    </div>
</div><?php page_end(); ?>