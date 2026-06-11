<?php

use Illuminate\Support\Facades\Route;

// Beranda
Route::get('/', function () {
    $fitur = [
        [
            'icon'      => 'bi-lightning-charge-fill',
            'warna'     => 'primary',
            'judul'     => 'Performa Tinggi',
            'deskripsi' => 'Dibangun dengan Laravel 13 yang cepat dan efisien untuk pengalaman pengguna terbaik.',
        ],
        [
            'icon'      => 'bi-shield-check-fill',
            'warna'     => 'success',
            'judul'     => 'Keamanan Terjamin',
            'deskripsi' => 'Sistem keamanan berlapis dengan autentikasi modern untuk melindungi data Anda.',
        ],
        [
            'icon'      => 'bi-palette-fill',
            'warna'     => 'warning',
            'judul'     => 'Desain Modern',
            'deskripsi' => 'Tampilan responsif menggunakan Bootstrap 5 yang indah di semua perangkat.',
        ],
    ];

    return view('pages.beranda', compact('fitur'));
})->name('home');

// Tentang
Route::get('/tentang', function () {
    $tim = [
        ['nama' => 'Andi Saputra', 'peran' => 'Lead Developer',   'foto' => 'https://i.pravatar.cc/150?img=11'],
        ['nama' => 'Budi Santoso', 'peran' => 'UI/UX Designer',   'foto' => 'https://i.pravatar.cc/150?img=12'],
        ['nama' => 'Citra Dewi',   'peran' => 'Backend Engineer', 'foto' => 'https://i.pravatar.cc/150?img=13'],
        ['nama' => 'Dian Pratama', 'peran' => 'Project Manager',  'foto' => 'https://i.pravatar.cc/150?img=14'],
    ];

    return view('pages.tentang', compact('tim'));
})->name('tentang');

// Portofolio
Route::get('/portofolio', function () {
    $proyek = [
        ['judul' => 'Aplikasi Toko Online',     'kategori' => 'Web',    'teknologi' => 'Laravel, MySQL',     'warna' => 'primary'],
        ['judul' => 'Sistem Manajemen Sekolah', 'kategori' => 'Web',    'teknologi' => 'Laravel, Bootstrap',  'warna' => 'success'],
        ['judul' => 'Aplikasi Kasir',           'kategori' => 'Mobile', 'teknologi' => 'Flutter, Firebase',   'warna' => 'warning'],
        ['judul' => 'Landing Page Bisnis',      'kategori' => 'Web',    'teknologi' => 'HTML, CSS, JS',       'warna' => 'danger'],
        ['judul' => 'API Restoran',             'kategori' => 'API',    'teknologi' => 'Laravel Sanctum',     'warna' => 'info'],
        ['judul' => 'Blog Platform',            'kategori' => 'Web',    'teknologi' => 'Laravel, Livewire',   'warna' => 'secondary'],
    ];

    return view('pages.portofolio', compact('proyek'));
})->name('portofolio');

// Blog
Route::get('/blog', function () {
    $artikel = [
        [
            'judul'     => 'Mengenal Laravel 13: Fitur Terbaru yang Wajib Kamu Tahu',
            'ringkasan' => 'Laravel 13 hadir dengan berbagai fitur baru yang memudahkan pengembangan aplikasi web modern.',
            'tanggal'   => '10 Juni 2025',
            'kategori'  => 'Laravel',
            'warna'     => 'danger',
            'menit'     => 5,
        ],
        [
            'judul'     => 'Tips Memaksimalkan Bootstrap 5 untuk UI yang Lebih Baik',
            'ringkasan' => 'Bootstrap 5 menyediakan banyak utilitas yang sering terlewatkan oleh developer pemula.',
            'tanggal'   => '5 Juni 2025',
            'kategori'  => 'CSS',
            'warna'     => 'primary',
            'menit'     => 4,
        ],
        [
            'judul'     => 'Blade Component: Cara Reuse Kode di Laravel',
            'ringkasan' => 'Blade component adalah salah satu fitur terbaik Laravel untuk membuat kode yang lebih terorganisir.',
            'tanggal'   => '1 Juni 2025',
            'kategori'  => 'Blade',
            'warna'     => 'success',
            'menit'     => 6,
        ],
        [
            'judul'     => 'Panduan Lengkap Routing di Laravel untuk Pemula',
            'ringkasan' => 'Routing adalah fondasi dari setiap aplikasi Laravel. Pelajari semua jenisnya di sini.',
            'tanggal'   => '25 Mei 2025',
            'kategori'  => 'Laravel',
            'warna'     => 'warning',
            'menit'     => 7,
        ],
    ];

    return view('pages.blog', compact('artikel'));
})->name('blog');

// Kontak
Route::get('/kontak', function () {
    return view('pages.kontak');
})->name('kontak');