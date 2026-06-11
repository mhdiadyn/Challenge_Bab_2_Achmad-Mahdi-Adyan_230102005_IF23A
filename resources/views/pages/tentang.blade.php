@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

<div class="container my-5">

    {{-- Header --}}
    <div class="text-center mb-5">
        <h1 class="fw-bold">Tentang <span class="text-primary">Kami</span></h1>
        <p class="text-muted">Kenali tim hebat di balik Belajar Laravel</p>
    </div>

    {{-- Cerita Singkat --}}
    <div class="row align-items-center gy-4 mb-5">
        <div class="col-md-6">
            <h2 class="fw-bold">Berawal dari Semangat <span class="text-primary">Belajar</span></h2>
            <p class="text-muted mt-3">
                Proyek ini lahir dari sekumpulan mahasiswa yang bersemangat belajar pengembangan web
                menggunakan Laravel. Kami percaya bahwa kolaborasi dan dedikasi adalah kunci untuk
                menciptakan produk digital yang berkualitas tinggi.
            </p>
            <p class="text-muted">
                Dengan semangat belajar yang tinggi, kami terus mengembangkan kemampuan mulai dari
                routing, blade template, hingga komponen yang reusable.
            </p>
            <div class="row text-center mt-4 gy-3">
                <div class="col-4">
                    <h4 class="fw-bold text-primary mb-0">20+</h4>
                    <small class="text-muted">Proyek Selesai</small>
                </div>
                <div class="col-4">
                    <h4 class="fw-bold text-success mb-0">15+</h4>
                    <small class="text-muted">Klien Puas</small>
                </div>
                <div class="col-4">
                    <h4 class="fw-bold text-warning mb-0">3+</h4>
                    <small class="text-muted">Tahun Pengalaman</small>
                </div>
            </div>
        </div>
        <div class="col-md-6 text-center">
            <img src="https://via.placeholder.com/480x300/0d6efd/ffffff?text=Tim+Belajar+Laravel"
                 alt="Tim" class="img-fluid rounded-4 shadow">
        </div>
    </div>

    {{-- Tim --}}
    <div class="text-center mb-4">
        <h2 class="fw-bold">Tim <span class="text-primary">Kami</span></h2>
        <p class="text-muted">Orang-orang berdedikasi yang membuat segalanya terjadi</p>
    </div>
    <div class="row gy-4 justify-content-center">
        @foreach ($tim as $anggota)
        <div class="col-sm-6 col-md-3">
            <div class="card feature-card border-0 shadow-sm text-center h-100">
                <div class="card-body p-4">
                    <img src="{{ $anggota['foto'] }}" alt="{{ $anggota['nama'] }}"
                         class="rounded-circle mb-3 border border-3 border-primary"
                         width="90" height="90">
                    <h6 class="fw-bold mb-1">{{ $anggota['nama'] }}</h6>
                    <small class="text-muted">{{ $anggota['peran'] }}</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

@endsection