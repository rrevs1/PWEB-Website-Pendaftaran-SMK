<?php
require __DIR__ . '/../config/app.php';
csrf_check();

if (current_user()) {
    redirect(home_for(current_user()['role']));
}

$errors = [];
$old = ['nama' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';
    $old = ['nama' => $nama, 'email' => $email];

    if (mb_strlen($nama) < 3) {
        $errors['nama'] = 'Nama lengkap minimal 3 karakter.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email belum benar.';
    }
    if (strlen($pass) < 8) {
        $errors['password'] = 'Kata sandi minimal 8 karakter.';
    }
    if ($pass !== $konfirmasi) {
        $errors['konfirmasi'] = 'Konfirmasi kata sandi tidak sama.';
    }
    if (!$errors) {
        $cek = db()->prepare('SELECT 1 FROM users WHERE email = ?');
        $cek->execute([$email]);
        if ($cek->fetch()) {
            $errors['email'] = 'Email ini sudah terdaftar. Silakan masuk.';
        }
    }
    if (!$errors) {
        db()->prepare('INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)')
            ->execute([$nama, $email, password_hash($pass, PASSWORD_DEFAULT), 'siswa']);
        flash('ok', 'Akun berhasil dibuat. Silakan masuk.');
        redirect('auth/login.php');
    }
}

$title = 'Buat akun';
$area = 'auth';
require __DIR__ . '/../includes/header.php';
?>
<div class="auth">
    <section class="auth-side">
        <a href="<?= url('index.php') ?>" class="brand brand-light"><img src="<?= url('assets/images/logo.svg') ?>" alt="" class="logo"><span>SMK Nusantara</span></a>
        <div>
            <h2>Buat akun untuk memulai.</h2>
            <p>Isi nama, email, dan kata sandi. Setelah akun jadi, Anda bisa langsung masuk.</p>
        </div>
        <small>PPDB tahun ajaran <?= e(TAHUN_AJARAN) ?></small>
    </section>
    <section class="auth-form">
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <h1>Buat akun</h1>
            <p class="text-muted mb-4">Sudah punya akun? <a href="<?= url('auth/login.php') ?>">Masuk</a></p>
            <div class="mb-3">
                <label class="form-label" for="nama">Nama lengkap</label>
                <input class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>" id="nama" name="nama" value="<?= e($old['nama']) ?>" required>
                <div class="invalid-feedback"><?= e($errors['nama'] ?? '') ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" value="<?= e($old['email']) ?>" required>
                <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Kata sandi</label>
                <input type="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" id="password" name="password" required>
                <div class="invalid-feedback"><?= e($errors['password'] ?? '') ?></div>
            </div>
            <div class="mb-4">
                <label class="form-label" for="konfirmasi">Ulangi kata sandi</label>
                <input type="password" class="form-control <?= isset($errors['konfirmasi']) ? 'is-invalid' : '' ?>" id="konfirmasi" name="konfirmasi" required>
                <div class="invalid-feedback"><?= e($errors['konfirmasi'] ?? '') ?></div>
            </div>
            <button class="btn btn-brand w-100 py-2">Buat akun</button>
        </form>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
