<?php
// index.php : pintu masuk semua halaman. Mencocokkan alamat URL ke fungsi yang sesuai.
require __DIR__ . '/_app/boot.php';
require __DIR__ . '/_app/ui.php';
require __DIR__ . '/_app/pelanggan.php';
require __DIR__ . '/_app/penjual.php';
require __DIR__ . '/_app/admin.php';

$routes = [
    // umum
    'GET /' => 'r_root',
    'GET /login' => 'r_login',
    'POST /login' => 'r_login_post',
    'GET /daftar' => 'r_daftar',
    'POST /daftar' => 'r_daftar_post',
    'GET /keluar' => 'r_keluar',
    // pelanggan
    'GET /home' => 'r_home',
    'GET /menu' => 'r_menu',
    'POST /keranjang/tambah' => 'r_cart_add',
    'GET /keranjang' => 'r_cart',
    'POST /keranjang/ubah' => 'r_cart_change',
    'GET /opsi' => 'r_opsi',
    'POST /opsi' => 'r_opsi_post',
    'GET /bayar' => 'r_bayar',
    'POST /bayar' => 'r_bayar_post',
    'GET /qris' => 'r_qris',
    'POST /qris/bayar' => 'r_qris_bayar',
    'GET /status' => 'r_status',
    'GET /riwayat' => 'r_riwayat',
    'GET /profil' => 'r_profil',
    'POST /profil/ubah' => 'r_profil_ubah',
    'POST /profil/avatar' => 'r_profil_avatar',
    'POST /profil/password' => 'r_profil_password',
    // penjual
    'GET /penjual' => 'r_pen_home',
    'GET /penjual/pesanan' => 'r_pen_pesanan',
    'GET /penjual/pesanan/detail' => 'r_pen_pesanan_detail',
    'GET /penjual/riwayat' => 'r_pen_riwayat',
    'POST /penjual/status' => 'r_pen_status',
    'POST /penjual/buka' => 'r_pen_buka',
    'GET /penjual/menu' => 'r_pen_menu',
    'GET /penjual/menu/edit' => 'r_pen_menu_edit',
    'POST /penjual/menu/toggle' => 'r_pen_menu_toggle',
    'POST /penjual/menu/tambah' => 'r_pen_menu_tambah',
    'POST /penjual/menu/simpan' => 'r_pen_menu_simpan',
    'POST /penjual/menu/hapus' => 'r_pen_menu_hapus',
    'GET /penjual/profil' => 'r_pen_profil',
    'POST /penjual/profil/ubah' => 'r_pen_profil_ubah',
    'POST /penjual/profil/avatar' => 'r_pen_profil_avatar',
    'POST /penjual/profil/qris' => 'r_pen_profil_qris',
    'POST /penjual/profil/notifikasi' => 'r_pen_profil_notifikasi',
    // admin
    'GET /admin/masuk' => 'r_adm_masuk',
    'POST /admin/masuk' => 'r_adm_masuk_post',
    'GET /admin' => 'r_adm_home',
    'GET /admin/stand' => 'r_adm_stand',
    'POST /admin/stand/buka' => 'r_adm_stand_buka',
    'POST /admin/stand/tambah' => 'r_adm_stand_tambah',
    'POST /admin/stand/penjual' => 'r_adm_stand_penjual',
    'POST /admin/stand/reset' => 'r_adm_stand_reset',
    'POST /admin/stand/hapus' => 'r_adm_stand_hapus',
    'GET /admin/pengguna' => 'r_adm_pengguna',
    'GET /admin/pengguna/tambah' => 'r_adm_pengguna_tambah',
    'POST /admin/pengguna/simpan' => 'r_adm_pengguna_simpan',
    'POST /admin/pengguna/status' => 'r_adm_pengguna_status',
    'GET /admin/kategori' => 'r_adm_kategori',
    'POST /admin/kategori/tambah' => 'r_adm_kategori_tambah',
    'POST /admin/kategori/hapus' => 'r_adm_kategori_hapus',
    'GET /admin/menu' => 'r_adm_menu',
    'GET /admin/laporan' => 'r_adm_laporan',
    'GET /admin/laporan/ekspor' => 'r_adm_laporan_ekspor',
    'GET /admin/pesanan' => 'r_adm_pesanan',
];


$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$path = (string) parse_url(
    $_SERVER['REQUEST_URI'] ?? '/',
    PHP_URL_PATH
);

// Hilangkan awalan /PICO saat dijalankan melalui XAMPP
$basePath = '/PICO';

if ($path === $basePath) {
    $path = '/';
} elseif (str_starts_with($path, $basePath . '/')) {
    $path = substr($path, strlen($basePath));
}

$path = rtrim($path, '/') ?: '/';

// Layani file statis dari public/ (css, js, img) bila server tidak melakukannya sendiri.
if (preg_match('#^/(css|js|img)/[A-Za-z0-9._-]+$#', $path)) {
    $f = dirname(__DIR__) . '/public' . $path;
    $types = [
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        'css' => 'text/css; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
    ];
    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
    if (is_file($f) && isset($types[$ext])) {
        header('Content-Type: ' . $types[$ext]);
        header('Cache-Control: public, max-age=86400');
        header('Content-Length: ' . filesize($f));
        readfile($f);
        exit;
    }
}

if ($method === 'POST')
    check_origin();


try {
    $h = $routes["$method $path"] ?? null;
    if ($h)
        $h();
    else {
        http_response_code(404);
        layout('Tidak ditemukan', '<div class="empty">Halaman tidak ditemukan.</div><div class="bd"><a class="btn sec" href="/">Ke beranda</a></div>');
    }
} catch (SbError $x) {
    if ($x->getCode() === 401) {
        clear_session();
        redirect('/');
    }
    http_response_code(500);
    layout('Terjadi masalah', '<div class="empty">Terjadi masalah saat menghubungi database:<br><b>' . e($x->getMessage()) . '</b></div><div class="bd"><a class="btn sec" href="/">Coba lagi</a></div>');
}