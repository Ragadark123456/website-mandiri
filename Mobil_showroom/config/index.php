<?php
// Router sederhana untuk folder showroom
require __DIR__ . '/config.php';

$page = $_GET['page'] ?? 'home';
$public_pages = [
    'home' => 'pages/index.php',
    'login' => 'pages/login.php',
    'daftar' => 'pages/daftar.php',
    'mobil' => 'pages/mobil.php',
    'mobil-detail' => 'pages/mobil-detail.php',
    'kontak' => 'pages/kontak.php'
];

if (isset($public_pages[$page])) {
    include __DIR__ . '/../config/header.php';
    include __DIR__ . '/../' . $public_pages[$page];
    include __DIR__ . '/../config/footer.php';
} else {
    $path = __DIR__ . '/../' . $page;
    if (file_exists($path)) {
        include $path;
    } else {
        include __DIR__ . '/../config/header.php';
        echo "<div class='container py-5'><h3>Halaman tidak ditemukan</h3></div>";
        include __DIR__ . '/../config/footer.php';
    }
}
?>