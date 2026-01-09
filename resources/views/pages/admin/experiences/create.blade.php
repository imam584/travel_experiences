@extends('layouts.main')

@section('title', 'Tambah Pengalaman Baru')

@section('content')

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Tambah Pengalaman Baru</h4>
                </div>
                <div class="card-body">

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.experiences.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" 
                                   value="{{ old('title') }}" required placeholder="Contoh: Wisata Bromo">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Lokasi <span class="text-danger">*</span></label>
                            <input type="text" name="location" class="form-control" 
                                   value="{{ old('location') }}" required placeholder="Contoh: Probolinggo, Jawa Timur">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="5" required placeholder="Ceritakan pengalaman Anda...">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Gambar <span class="text-danger">*</span></label>
                            <input type="file" name="image" class="form-control" 
                                   accept="image/*" required onchange="previewImage(event)">
                            <small class="text-muted">Format: JPG, PNG, GIF (Max: 2MB)</small>
                            
                            <div class="mt-3">
                                <img id="preview" class="img-thumbnail" style="max-height: 200px; display: none;">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.experiences.index') }}" class="btn btn-secondary">
                                ← Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                💾 Simpan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}
</script>

@endsection