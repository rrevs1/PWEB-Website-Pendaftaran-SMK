<?php
require __DIR__ . '/../config/app.php';
csrf_check();

if (current_user()) {
    redirect(home_for(current_user()['role']));
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pass = $_POST['password'] ?? '';
    $st = db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([$email]);
    $user = $st->fetch();
    if ($user && password_verify($pass, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id_user'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        redirect(home_for($user['role']));
    }
    $error = 'Email atau kata sandi tidak cocok.';
}

$title = 'Masuk';
$area = 'auth';
require __DIR__ . '/../includes/header.php';
?>
<div class="auth">
    <section class="auth-side">
        <a href="<?= url('index.php') ?>" class="brand brand-light"><img src="<?= url('assets/images/logo.svg') ?>" alt="" class="logo"><span>SMK Nusantara</span></a>
        <div>
            <h2>Masuk ke akun Anda.</h2>
            <p>Gunakan email dan kata sandi yang sudah Anda daftarkan untuk membuka halaman akun.</p>
        </div>
        <small>PPDB tahun ajaran <?= e(TAHUN_AJARAN) ?></small>
    </section>
    <section class="auth-form">
        <form method="post">
            <?= csrf_field() ?>
            <h1>Masuk</h1>
            <p class="text-muted mb-4">Belum punya akun? <a href="<?= url('auth/register.php') ?>">Buat akun</a></p>
            <?= show_flash() ?>
            <?php if ($error): ?><div class="note note-bad"><?= e($error) ?></div><?php endif; ?>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">Kata sandi</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button class="btn btn-brand w-100 py-2">Masuk</button>
        </form>
    </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
