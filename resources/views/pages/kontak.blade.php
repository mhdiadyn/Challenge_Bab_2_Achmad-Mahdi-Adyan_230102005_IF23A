@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

<div class="container my-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">Hubungi <span class="text-primary">Kami</span></h1>
        <p class="text-muted">Ada pertanyaan atau ingin bekerja sama? Kami siap membantu!</p>
    </div>

    <div class="row justify-content-center gy-4">

        {{-- Info Kontak --}}
        <div class="col-md-4">
            <h5 class="fw-bold mb-4">Informasi Kontak</h5>
            <div class="d-flex align-items-start mb-4">
                <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                    <i class="bi bi-geo-alt-fill text-primary fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-semibold mb-1">Alamat</h6>
                    <p class="text-muted small mb-0">Jl. Teknologi No. 1, Bandung, Jawa Barat</p>
                </div>
            </div>
            <div class="d-flex align-items-start mb-4">
                <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3">
                    <i class="bi bi-envelope-fill text-success fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-semibold mb-1">Email</h6>
                    <p class="text-muted small mb-0">halo@belajarlaravel.com</p>
                </div>
            </div>
            <div class="d-flex align-items-start mb-4">
                <div class="bg-warning bg-opacity-10 p-3 rounded-3 me-3">
                    <i class="bi bi-telephone-fill text-warning fs-5"></i>
                </div>
                <div>
                    <h6 class="fw-semibold mb-1">Telepon</h6>
                    <p class="text-muted small mb-0">+62 812-3456-7890</p>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="fw-bold mb-4">Kirim Pesan</h5>
                <form>
                    @csrf
                    <div class="row gy-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control" placeholder="John Doe">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" placeholder="john@example.com">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Subjek</label>
                            <input type="text" class="form-control" placeholder="Topik pesan Anda">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Layanan yang Diminati</label>
                            <select class="form-select">
                                <option value="">-- Pilih Layanan --</option>
                                <option>Pengembangan Web</option>
                                <option>Aplikasi Mobile</option>
                                <option>Desain UI/UX</option>
                                <option>Konsultasi IT</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Pesan</label>
                            <textarea class="form-control" rows="5"
                                placeholder="Tuliskan pesan Anda di sini..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                                <i class="bi bi-send-fill me-2"></i>Kirim Pesan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection