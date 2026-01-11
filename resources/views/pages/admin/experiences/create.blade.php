@extends('layouts.main')

@section('title', 'Tambah Pengalaman Baru')

@section('content')

<style>
    .create-wrapper {
        padding-top: 100px;
        background-color: #f8fafc;
        min-height: 100vh;
    }
    .form-card {
        border: none;
        border-radius: 24px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        background: white;
    }
    .form-label {
        font-size: 0.9rem;
        color: #475569;
        margin-bottom: 8px;
    }
    .form-control {
        border-radius: 12px;
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s;
    }
    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
    }
    .preview-box {
        border: 2px dashed #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        background: #f8fafc;
    }
    #preview {
        border-radius: 12px;
        width: 100%;
        max-height: 300px;
        object-fit: cover;
    }
</style>

<div class="create-wrapper">
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                {{-- JUDUL HALAMAN --}}
                <div class="mb-4">
                    <h2 class="fw-800 text-dark">Bagikan Pengalaman Baru</h2>
                    <p class="text-muted">Isi detail di bawah ini untuk menambahkan destinasi baru ke dalam daftar.</p>
                </div>

                <div class="card form-card">
                    <div class="card-body p-4 p-md-5">

                        @if($errors->any())
                            <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4">
                                <ul class="mb-0 small">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.experiences.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-4">
                                {{-- JUDUL --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Judul Cerita <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" 
                                           value="{{ old('title') }}" required placeholder="Contoh: Senja Syahdu di Pantai Parangtritis">
                                </div>

                                {{-- LOKASI --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Lokasi Destinasi <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bi bi-geo-alt"></i></span>
                                        <input type="text" name="location" class="form-control rounded-end-3" 
                                               value="{{ old('location') }}" required placeholder="Contoh: Bantul, Yogyakarta">
                                    </div>
                                </div>

                                {{-- DESKRIPSI --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Deskripsi Pengalaman <span class="text-danger">*</span></label>
                                    <textarea name="description" class="form-control" rows="6" required 
                                              placeholder="Tuliskan detail perjalanan, tips, atau kesan menarik lainnya...">{{ old('description') }}</textarea>
                                </div>

                                {{-- UPLOAD GAMBAR --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Foto Utama <span class="text-danger">*</span></label>
                                    <div class="preview-box mb-3">
                                        <div id="placeholder-text" class="py-4">
                                            <i class="bi bi-cloud-arrow-up display-5 text-muted"></i>
                                            <p class="text-muted small mt-2">Klik tombol di bawah untuk memilih gambar</p>
                                        </div>
                                        <img id="preview" style="display: none;">
                                    </div>
                                    <input type="file" name="image" class="form-control" 
                                           accept="image/*" required onchange="previewImage(event)">
                                    <div class="d-flex justify-content-between mt-2">
                                        <small class="text-muted">Rekomendasi: Lanskap (16:9), Max 2MB</small>
                                        <small class="text-muted">Format: JPG, PNG</small>
                                    </div>
                                </div>

                                {{-- TOMBOL AKSI --}}
                                <div class="col-md-12 pt-4 border-top mt-5 d-flex justify-content-between">
                                    <a href="{{ route('admin.experiences.index') }}" class="btn btn-light rounded-pill px-4 fw-bold text-muted">
                                        Batal
                                    </a>
                                    <button type="submit" class="btn btn-info text-white rounded-pill px-5 fw-bold shadow-sm">
                                        <i class="bi bi-send-fill me-2"></i>Publish Sekarang
                                    </button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const placeholder = document.getElementById('placeholder-text');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        }
        reader.readAsDataURL(file);
    }
}
</script>

@endsection