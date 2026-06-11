@extends('layouts.app')

@section('title', 'Portofolio')

@section('content')

<div class="container my-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Porto<span class="text-primary">folio</span></h1>
        <p class="text-muted">Kumpulan proyek terbaik yang pernah kami kerjakan</p>
    </div>

    <div class="row gy-4">
        @foreach ($proyek as $item)
        <div class="col-sm-6 col-md-4">
            <div class="card feature-card border-0 shadow-sm h-100">
                <div class="card-img-top d-flex align-items-center justify-content-center
                            bg-{{ $item['warna'] }} bg-opacity-10" style="height: 150px;">
                    <i class="bi bi-window-fullscreen fs-1 text-{{ $item['warna'] }}"></i>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="card-title fw-bold mb-0">{{ $item['judul'] }}</h6>
                        <span class="badge bg-{{ $item['warna'] }} ms-2">{{ $item['kategori'] }}</span>
                    </div>
                    <p class="card-text text-muted small">
                        <i class="bi bi-tools me-1"></i>{{ $item['teknologi'] }}
                    </p>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                    <a href="#" class="btn btn-sm btn-{{ $item['warna'] }} me-1">
                        <i class="bi bi-eye me-1"></i>Demo
                    </a>
                    <a href="#" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-github me-1"></i>Kode
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

@endsection