@extends('layouts.main')

@section('title', 'Edit Pengalaman')

@section('content')

<style>
    .edit-wrapper {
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
    .form-control {
        border-radius: 12px;
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
    }
    .image-comparison-box {
        background: #f1f5f9;
        border-radius: 20px;
        padding: 20px;
    }
    .img-edit-preview {
        border-radius: 12px;
        width: 100%;
        height: 180px;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .label-badge {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        display: block;
    }
</style>

<div class="edit-wrapper">
    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                {{-- HEADER --}}
                <div class="mb-4">
                    <h2 class="fw-800 text-dark">Perbarui Cerita</h2>
                    <p class="text-muted">Lakukan perubahan pada detail destinasi <strong>"{{ $experience->title }}"</strong>.</p>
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

                        <form action="{{ route('admin.experiences.update', $experience->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">
                                {{-- JUDUL --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Judul Destinasi</label>
                                    <input type="text" name="title" class="form-control" 
                                           value="{{ old('title', $experience->title) }}" required>
                                </div>

                                {{-- LOKASI --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Lokasi</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-3"><i class="bi bi-geo-alt"></i></span>
                                        <input type="text" name="location" class="form-control rounded-end-3" 
                                               value="{{ old('location', $experience->location) }}" required>
                                    </div>
                                </div>

                                {{-- DESKRIPSI --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">Deskripsi Pengalaman</label>
                                    <textarea name="description" class="form-control" rows="6" required>{{ old('description', $experience->description) }}</textarea>
                                </div>

                                {{-- GAMBAR SECTION --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold mb-3">Manajemen Gambar</label>
                                    <div class="image-comparison-box">
                                        <div class="row">
                                            <div class="col-md-6 mb-3 mb-md-0">
                                                <span class="label-badge text-muted">Gambar Saat Ini</span>
                                                <img src="{{ asset('storage/' . $experience->image) }}" class="img-edit-preview">
                                            </div>
                                            <div class="col-md-6">
                                                <span class="label-badge text-warning">Pratinjau Baru</span>
                                                <div id="new-preview-wrapper" class="d-flex align-items-center justify-content-center h-100 border rounded-3 bg-white" style="min-height: 180px;">
                                                    <img id="preview" class="img-edit-preview" style="display: none;">
                                                    <span id="no-file-text" class="text-muted small">Pilih file baru...</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                                        <small class="text-muted d-block mt-2">Biarkan kosong jika tidak ingin mengganti gambar.</small>
                                    </div>
                                </div>

                                {{-- ACTIONS --}}
                                <div class="col-md-12 pt-4 border-top mt-5 d-flex justify-content-between">
                                    <a href="{{ route('admin.experiences.index') }}" class="btn btn-light rounded-pill px-4 fw-bold text-muted">
                                        Kembali
                                    </a>
                                    <button type="submit" class="btn btn-warning text-white rounded-pill px-5 fw-bold shadow-sm">
                                        <i class="bi bi-arrow-repeat me-2"></i>Update Data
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
    const noFileText = document.getElementById('no-file-text');
    const wrapper = document.getElementById('new-preview-wrapper');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            noFileText.style.display = 'none';
            wrapper.classList.remove('border');
        }
        reader.readAsDataURL(file);
    }
}
</script>

@endsection