@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- Hero Section (full width, tanpa container) --}}
<section class="hero-section text-white text-center px-3">
    <div class="container">
        <span class="badge bg-light text-primary fw-semibold mb-3 px-3 py-2">
            <i class="bi bi-stars"></i> Laravel 13 + Bootstrap 5
        </span>
        <h1 class="display-4 fw-bold mb-3">
            Selamat Datang di <br><span class="text-warning">Belajar Laravel</span>
        </h1>
        <p class="lead mb-4 opacity-75">
            Website multi-halaman modern yang dibangun dengan Laravel 13.<br>
            Praktikum Bab 2 — Routing, Blade Template & Components.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('portofolio') }}" class="btn btn-warning btn-lg fw-semibold px-4">
                <i class="bi bi-grid-fill me-2"></i>Lihat Portofolio
            </a>
            <a href="{{ route('kontak') }}" class="btn btn-outline-light btn-lg px-4">
                <i class="bi bi-envelope me-2"></i>Hubungi Kami
            </a>
        </div>
    </div>
</section>

{{-- Fitur Cards --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Mengapa Memilih Kami?</h2>
            <p class="text-muted">Kami berkomitmen memberikan yang terbaik untuk setiap proyek.</p>
        </div>
        <div class="row gy-4 justify-content-center">
            @foreach ($fitur as $item)
            <div class="col-md-4">
                <div class="card feature-card border-0 shadow-sm h-100 text-center p-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <span class="bg-{{ $item['warna'] }} bg-opacity-10 p-3 rounded-circle d-inline-flex">
                                <i class="bi {{ $item['icon'] }} fs-2 text-{{ $item['warna'] }}"></i>
                            </span>
                        </div>
                        <h5 class="card-title fw-bold">{{ $item['judul'] }}</h5>
                        <p class="card-text text-muted">{{ $item['deskripsi'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="py-5 bg-primary bg-opacity-10">
    <div class="container text-center">
        <h3 class="fw-bold mb-3">Siap Memulai Proyek Bersama Kami?</h3>
        <p class="text-muted mb-4">Hubungi kami sekarang dan wujudkan ide Anda menjadi kenyataan.</p>
        <a href="{{ route('kontak') }}" class="btn btn-primary btn-lg px-5">
            <i class="bi bi-rocket-takeoff me-2"></i>Mulai Sekarang
        </a>
    </div>
</section>

@endsection