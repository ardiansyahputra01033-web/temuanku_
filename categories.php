<?php require 'config.php';
require 'partials.php';
admin_only();
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $act = $_POST['act'] ?? '';
    $name = trim($_POST['nama_kategori'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    if ($act === 'save') {
        if ($name === '') $err = 'Nama kategori wajib diisi.';
        elseif ($id) {
            $st = $db->prepare('UPDATE kategori_barang SET nama_kategori=? WHERE id=?');
            $st->bind_param('si', $name, $id);
            $st->execute();
            $st->close();
            flash('success', 'Kategori diperbarui.');
            go('categories.php');
        } else {
            $st = $db->prepare('INSERT INTO kategori_barang(nama_kategori) VALUES(?)');
            $st->bind_param('s', $name);
            $st->execute();
            $st->close();
            flash('success', 'Kategori ditambahkan.');
            go('categories.php');
        }
    } elseif ($act === 'delete') {
        try {
            $st = $db->prepare('DELETE FROM kategori_barang WHERE id=?');
            $st->bind_param('i', $id);
            $st->execute();
            $st->close();
            flash('success', 'Kategori dihapus.');
        } catch (Throwable $e) {
            flash('error', 'Kategori masih digunakan laporan, sehingga tidak dapat dihapus.');
        }
        go('categories.php');
    }
}
$edit = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $st = $db->prepare('SELECT * FROM kategori_barang WHERE id=?');
    $st->bind_param('i', $id);
    $st->execute();
    $edit = $st->get_result()->fetch_assoc();
    $st->close();
}
$rows = $db->query('SELECT k.*, (SELECT COUNT(*) FROM laporan_barang l WHERE l.id_kategori=k.id) AS jumlah FROM kategori_barang k ORDER BY nama_kategori');
page_start('Kategori Barang', 'categories'); ?>
<div class="page-heading">
    <div>
        <h1>Kategori Barang</h1>
        <p>Tambah, ubah, dan hapus kategori laporan barang.</p>
    </div>
</div>
<div class="content-card">
    <div class="card-head">
        <h3><?= $edit ? 'Ubah Kategori' : 'Tambah Kategori' ?></h3>
    </div>
    <div class="card-body"><?php if ($err): ?><div class="alert error"><?= e($err) ?></div><?php endif; ?><form method="post" class="toolbar"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="act" value="save"><input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>"><input class="search" name="nama_kategori" required maxlength="50" placeholder="Nama kategori" value="<?= e($edit['nama_kategori'] ?? '') ?>"><button class="btn btn-primary">Simpan Kategori</button><?php if ($edit): ?><a class="btn btn-light" href="categories.php">Batal</a><?php endif; ?></form>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama kategori</th>
                    <th>Jumlah laporan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody><?php while ($r = $rows->fetch_assoc()): ?><tr>
                        <td><?= $r['id'] ?></td>
                        <td><b><?= e($r['nama_kategori']) ?></b></td>
                        <td><?= $r['jumlah'] ?></td>
                        <td>
                            <div class="actions"><a class="action" href="categories.php?edit=<?= $r['id'] ?>">Ubah</a>
                                <form class="inline-form" method="post" data-confirm="Hapus kategori ini?"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="action">Hapus</button></form>
                            </div>
                        </td>
                    </tr><?php endwhile; ?></tbody>
        </table>
    </div>
</div><?php page_end(); ?>