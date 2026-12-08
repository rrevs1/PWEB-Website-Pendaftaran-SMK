<?php
require __DIR__ . '/config/app.php';

$fotoSekolah = url('assets/images/' . (is_file(__DIR__ . '/assets/images/sekolah.jpg') ? 'sekolah.jpg' : 'sekolah.svg'));
$fotoKelas = url('assets/images/' . (is_file(__DIR__ . '/assets/images/kelas.jpg') ? 'kelas.jpg' : 'kelas.svg'));

$ikon = [
    'orang' => '<svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.4"/><path d="M17 14c2.4 0 4 1.8 4 4.5"/></svg>',
    'berkas' => '<svg viewBox="0 0 24 24"><path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 12h6M9 16h6"/></svg>',
    'kalender' => '<svg viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="15" rx="1.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/></svg>',
    'buku' => '<svg viewBox="0 0 24 24"><path d="M4 5.5C4 4.7 4.7 4 5.5 4H11v15H5.5C4.7 19 4 18.3 4 17.5z"/><path d="M20 5.5c0-.8-.7-1.5-1.5-1.5H13v15h5.5c.8 0 1.5-.7 1.5-1.5z"/></svg>',
];

$title = 'Penerimaan Peserta Didik Baru';
$area = 'public';
require __DIR__ . '/includes/header.php';
?>
<section class="hero" style="--bg: url('<?= e($fotoSekolah) ?>')">
    <div class="container">
        <p class="kicker">Penerimaan peserta didik baru <?= e(TAHUN_AJARAN) ?></p>
        <h1><b>SMK</b> Nusantara</h1>
        <p class="lead-text">Buat akun calon siswa lalu masuk untuk mengikuti proses PPDB SMK Nusantara secara daring.</p>
        <a href="<?= url('auth/register.php') ?>" class="btn btn-tour">Buat Akun</a>
    </div>
</section>

<div class="quick">
    <div class="container">
        <div class="bar">
            <div class="q-item"><?= $ikon['orang'] ?><div><strong>Akun Calon Siswa</strong><span>Daftar dengan email aktif</span></div></div>
            <div class="q-item"><?= $ikon['berkas'] ?><div><strong>Data Aman</strong><span>Kata sandi disimpan terenkripsi</span></div></div>
            <div class="q-item"><?= $ikon['buku'] ?><div><strong>Masuk Sesuai Peran</strong><span>Siswa dan admin berbeda</span></div></div>
            <div class="q-item"><?= $ikon['kalender'] ?><div><strong>Tahun Ajaran</strong><span><?= e(TAHUN_AJARAN) ?></span></div></div>
        </div>
    </div>
</div>

<div class="container-fluid p-0">
    <div class="container p-0">
        <div class="split">
            <div class="pic" style="--bg: url('<?= e($fotoKelas) ?>')"></div>
            <div class="navy">
                <h2>Akun Calon Siswa</h2>
                <div class="green">Tahun ajaran <?= e(TAHUN_AJARAN) ?></div>
                <p>Semua proses PPDB dimulai dari akun. Buat akun satu kali, lalu masuk kapan saja dari perangkat apa pun.</p>
                <a href="<?= url('auth/register.php') ?>" class="btn btn-green">Buat Akun</a>
            </div>
        </div>
    </div>
</div>

<section class="about" id="tentang" style="--bg: url('<?= e($fotoSekolah) ?>')">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <a href="<?= url('index.php') ?>" class="brand brand-light"><img src="<?= url('assets/images/logo.svg') ?>" alt="" class="logo"><span class="brand-serif text-white">SMK <em>Nusantara</em></span></a>
                <div class="ab-title">Tentang Sekolah</div>
            </div>
            <div class="col-lg-8">
                <p class="big">SMK Nusantara membekali siswa dengan keterampilan siap kerja di bidang teknologi, bisnis, dan jasa.</p>
                <p>Penerimaan siswa baru dilakukan secara daring supaya lebih mudah dan cepat. Calon siswa cukup membuat akun, lalu masuk untuk mengikuti tahapan berikutnya.</p>
            </div>
        </div>
    </div>
</section>

<section class="bottom" id="kontak">
    <div class="left">
        <div class="bt-title">Kontak Panitia</div>
        <div class="sched-row"><div><strong>Email</strong><small><?= e(KONTAK_EMAIL) ?></small></div></div>
        <div class="sched-row"><div><strong>Telepon</strong><small><?= e(KONTAK_TELP) ?></small></div></div>
        <div class="sched-row"><div><strong>Alamat</strong><small><?= e(KONTAK_ALAMAT) ?></small></div></div>
    </div>
    <div class="right" style="--bg: url('<?= e($fotoSekolah) ?>')">
        <div class="ql-title">Tautan Cepat</div>
        <div class="ql">
            <a href="<?= url('auth/register.php') ?>">Buat akun calon siswa</a>
            <a href="<?= url('auth/login.php') ?>">Masuk ke akun</a>
            <a href="#tentang">Tentang sekolah</a>
            <a href="mailto:<?= e(KONTAK_EMAIL) ?>">Hubungi panitia</a>
        </div>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
