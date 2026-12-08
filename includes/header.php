<?php
$area = $area ?? 'public';
$u = current_user();
$self = basename($_SERVER['SCRIPT_NAME']);
$menus = [
    'siswa' => [
        ['dashboard.php', 'Beranda'],
    ],
    'admin' => [
        ['dashboard.php', 'Beranda'],
    ],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'PPDB') ?> - PPDB SMK Nusantara</title>
<link rel="icon" type="image/svg+xml" href="<?= url('assets/images/logo.svg') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
<?php if ($area === 'public'): ?><link href="<?= url('assets/css/public.css') ?>" rel="stylesheet"><?php endif; ?>
</head>
<body class="area-<?= e($area) ?>">
<?php if ($area === 'public'): ?>
<div class="contactbar">
    <div class="container d-flex justify-content-between align-items-center gap-3">
        <div class="d-none d-md-flex gap-4">
            <span><?= e(KONTAK_EMAIL) ?></span>
            <span><?= e(KONTAK_TELP) ?></span>
        </div>
        <div class="d-flex gap-4 ms-md-auto">
            <a href="<?= url('auth/login.php') ?>">Masuk</a>
            <a href="<?= url('auth/register.php') ?>" class="cb-green">Buat akun</a>
        </div>
    </div>
</div>
<header class="topbar">
    <div class="container d-flex align-items-center justify-content-between py-3">
        <a href="<?= url('index.php') ?>" class="brand"><img src="<?= url('assets/images/logo.svg') ?>" alt="" class="logo"><span class="brand-serif">SMK <em>Nusantara</em></span></a>
        <nav class="d-none d-lg-flex gap-4 small fw-medium">
            <a href="<?= url('index.php') ?>" class="on">Beranda</a>
            <a href="<?= url('index.php#tentang') ?>">Tentang</a>
            <a href="<?= url('index.php#kontak') ?>">Kontak</a>
        </nav>
        <?php if ($u): ?>
            <a class="btn btn-accent btn-sm px-3" href="<?= url(home_for($u['role'])) ?>">Buka dashboard</a>
        <?php else: ?>
            <a class="btn btn-accent btn-sm px-3" href="<?= url('auth/register.php') ?>">Buat akun</a>
        <?php endif; ?>
    </div>
</header>
<?php elseif ($area !== 'auth'): ?>
<div class="shell">
    <aside class="side">
        <a href="<?= url('index.php') ?>" class="brand brand-light"><img src="<?= url('assets/images/logo.svg') ?>" alt="" class="logo"><span>PPDB Nusantara</span></a>
        <div class="side-label"><?= $area === 'admin' ? 'Panel panitia' : 'Calon siswa' ?></div>
        <nav class="side-nav">
            <?php foreach ($menus[$area] as [$file, $label]): ?>
                <a href="<?= url($area . '/' . $file) ?>" class="<?= $self === $file ? 'active' : '' ?>"><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="side-user">
            <div class="fw-semibold text-truncate"><?= e($u['nama']) ?></div>
            <div class="small text-truncate opacity-75"><?= e($u['email']) ?></div>
            <a href="<?= url('auth/logout.php') ?>" class="btn btn-sm btn-outline-light mt-3 w-100">Keluar</a>
        </div>
    </aside>
    <main class="main">
        <div class="page-head">
            <h1><?= e($title ?? '') ?></h1>
            <?php if (!empty($subtitle)): ?><p><?= e($subtitle) ?></p><?php endif; ?>
        </div>
        <?= show_flash() ?>
<?php endif; ?>
