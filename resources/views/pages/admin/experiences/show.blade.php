@extends('layouts.main')

@section('title', 'Detail - ' . $experience->title)

@section('content')

<style>
    .detail-wrapper {
        padding-top: 100px;
        background-color: #f8fafc;
        min-height: 100vh;
    }
    .info-card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        background: white;
        overflow: hidden;
    }
    .detail-header-img {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
    }
    .info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #94a3b8;
        font-weight: 700;
        margin-bottom: 5px;
    }
    .info-value {
        color: #1e293b;
        font-weight: 500;
        margin-bottom: 20px;
    }
    .description-box {
        background: #f1f5f9;
        padding: 20px;
        border-radius: 15px;
        line-height: 1.7;
        color: #475569;
    }
</style>

<div class="detail-wrapper">
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                {{-- NAVIGASI ATAS --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <a href="{{ route('admin.experiences.index') }}" class="text-decoration-none text-muted fw-bold small">
                            <i class="bi bi-arrow-left me-1"></i> KEMBALI KE DAFTAR
                        </a>
                        <h2 class="fw-800 mt-2">Pratinjau Data</h2>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.experiences.edit', $experience->id) }}" class="btn btn-warning text-white rounded-pill px-4 fw-bold">
                            <i class="bi bi-pencil-square me-2"></i>Edit
                        </a>
                        <form action="{{ route('admin.experiences.destroy', $experience->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger rounded-pill px-4 fw-bold">
                                <i class="bi bi-trash me-2"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card info-card">
                    {{-- GAMBAR UTAMA --}}
                    <img src="{{ asset('storage/' . $experience->image) }}" class="detail-header-img" alt="{{ $experience->title }}">
                    
                    <div class="card-body p-4 p-md-5">
                        <div class="row">
                            {{-- KOLOM KIRI --}}
                            <div class="col-md-4 border-end">
                                <div class="info-group">
                                    <p class="info-label">ID Data</p>
                                    <p class="info-value">#{{ $experience->id }}</p>
                                </div>
                                <div class="info-group">
                                    <p class="info-label">Lokasi</p>
                                    <p class="info-value text-info">
                                        <i class="bi bi-geo-alt-fill me-1"></i> {{ $experience->location }}
                                    </p>
                                </div>
                                <div class="info-group">
                                    <p class="info-label">Nama File</p>
                                    <p class="info-value small text-muted text-break">{{ $experience->image }}</p>
                                </div>
                                <div class="info-group">
                                    <p class="info-label">Waktu Input</p>
                                    <p class="info-value small">{{ $experience->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                <div class="info-group">
                                    <p class="info-label">Terakhir Diperbarui</p>
                                    <p class="info-value small">{{ $experience->updated_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>

                            {{-- KOLOM KANAN --}}
                            <div class="col-md-8 ps-md-4">
                                <p class="info-label">Judul Pengalaman</p>
                                <h3 class="fw-bold text-dark mb-4">{{ $experience->title }}</h3>

                                <p class="info-label">Isi Cerita / Deskripsi</p>
                                <div class="description-box">
                                    {!! nl2br(e($experience->description)) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection