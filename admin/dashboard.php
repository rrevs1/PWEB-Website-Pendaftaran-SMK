<?php
require __DIR__ . '/../config/app.php';
require_role('admin');

$db = db();
$totalSiswa = (int) $db->query("SELECT COUNT(*) FROM users WHERE role = 'siswa'")->fetchColumn();
$totalAdmin = (int) $db->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
$akun = $db->query("SELECT nama, email, role, created_at FROM users ORDER BY id_user DESC LIMIT 10")->fetchAll();

$title = 'Beranda admin';
$subtitle = 'Ringkasan akun yang terdaftar di sistem PPDB.';
$area = 'admin';
require __DIR__ . '/../includes/header.php';
?>
<div class="figures mb-4">
    <div><span class="f-label">Akun calon siswa</span><span class="f-value big"><?= $totalSiswa ?></span></div>
    <div><span class="f-label">Akun admin</span><span class="f-value big"><?= $totalAdmin ?></span></div>
</div>
<div class="panel p-0 table-wrap">
    <table class="tbl">
        <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Dibuat</th></tr></thead>
        <tbody>
        <?php foreach ($akun as $a): ?>
            <tr>
                <td><strong><?= e($a['nama']) ?></strong></td>
                <td><?= e($a['email']) ?></td>
                <td><?= $a['role'] === 'admin' ? 'Admin' : 'Calon siswa' ?></td>
                <td><?= e(tgl($a['created_at'], true)) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
