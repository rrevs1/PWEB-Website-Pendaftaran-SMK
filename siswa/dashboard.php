<?php
require __DIR__ . '/../config/app.php';
require_role('siswa');

$user = current_user();
$st = db()->prepare('SELECT created_at FROM users WHERE id_user = ?');
$st->execute([$user['id']]);
$dibuat = $st->fetchColumn();

$title = 'Halo, ' . explode(' ', $user['nama'])[0];
$subtitle = 'Anda berhasil masuk sebagai calon siswa.';
$area = 'siswa';
require __DIR__ . '/../includes/header.php';
?>
<div class="figures mb-4">
    <div><span class="f-label">Nama</span><span class="f-value"><?= e($user['nama']) ?></span></div>
    <div><span class="f-label">Email</span><span class="f-value"><?= e($user['email']) ?></span></div>
    <div><span class="f-label">Akun dibuat</span><span class="f-value"><?= e(tgl($dibuat)) ?></span></div>
</div>
<div class="panel">
    <h2 class="panel-title">Tahun ajaran <?= e(TAHUN_AJARAN) ?></h2>
    <p class="mb-0 text-muted">Akun Anda sudah aktif. Fitur biodata dan pendaftaran akan tersedia pada tahap pengembangan berikutnya.</p>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
