<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

$docRoot = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$projectDir = str_replace('\\', '/', realpath(__DIR__ . '/..'));

define('BASE_URL', substr($projectDir, strlen($docRoot)));
define('TAHUN_AJARAN', '2027/2028');
define('KONTAK_EMAIL', 'ppdb@smknusantara.sch.id');
define('KONTAK_TELP', '(031) 555 0123');
define('KONTAK_ALAMAT', 'Jl. Pendidikan No. 12, Surabaya');

require __DIR__ . '/database.php';

function e($v)
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function url($path = '')
{
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect($path)
{
    header('Location: ' . url($path));
    exit;
}

function flash($type, $msg)
{
    $_SESSION['flash'] = [$type, $msg];
}

function show_flash()
{
    if (empty($_SESSION['flash'])) {
        return '';
    }
    [$type, $msg] = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<div class="note note-' . e($type) . '">' . e($msg) . '</div>';
}

function csrf_field()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrf_check()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            http_response_code(419);
            exit('Sesi formulir sudah kedaluwarsa. Muat ulang halaman lalu coba lagi.');
        }
    }
}

function current_user()
{
    return $_SESSION['user'] ?? null;
}

function home_for($role)
{
    return $role === 'admin' ? 'admin/dashboard.php' : 'siswa/dashboard.php';
}

function require_role($role)
{
    $u = current_user();
    if (!$u) {
        redirect('auth/login.php');
    }
    if ($u['role'] !== $role) {
        redirect(home_for($u['role']));
    }
    csrf_check();
}

function tgl($d, $withTime = false)
{
    if (!$d) {
        return '-';
    }
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $t = strtotime($d);
    $out = date('j', $t) . ' ' . $bulan[(int) date('n', $t)] . ' ' . date('Y', $t);
    return $withTime ? $out . ', ' . date('H:i', $t) : $out;
}
