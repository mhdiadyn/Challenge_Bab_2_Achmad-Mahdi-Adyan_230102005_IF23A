@extends('layouts.app')

@section('title', 'Blog')

@section('content')

<div class="container my-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Artikel <span class="text-primary">Blog</span></h1>
        <p class="text-muted">Tulisan seputar teknologi, pemrograman, dan pengembangan web</p>
    </div>

    <div class="row gy-4">
        @foreach ($artikel as $post)
        <div class="col-md-6">
            <div class="card feature-card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-{{ $post['warna'] }}">{{ $post['kategori'] }}</span>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>{{ $post['menit'] }} menit baca
                        </small>
                    </div>
                    <h5 class="card-title fw-bold">{{ $post['judul'] }}</h5>
                    <p class="card-text text-muted small">{{ $post['ringkasan'] }}</p>
                </div>
                <div class="card-footer bg-transparent d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="bi bi-calendar3 me-1"></i>{{ $post['tanggal'] }}
                    </small>
                    <a href="#" class="btn btn-sm btn-outline-primary">
                        Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

@endsection