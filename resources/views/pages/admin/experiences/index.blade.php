@extends('layouts.main')

@section('title', 'Admin - Dashboard Manage')

@section('content')
<style>
    .admin-wrapper {
        padding-top: 100px;
        background-color: #f8fafc;
        min-height: 100vh;
    }
    .card-table {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .table thead {
        background-color: #f1f5f9;
    }
    .table thead th {
        border: none;
        color: #64748b;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 20px;
    }
    .table tbody td {
        padding: 20px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .img-admin {
        border-radius: 12px;
        object-fit: cover;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .btn-action {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.3s;
        border: none;
    }
    .btn-action:hover {
        transform: translateY(-3px);
    }
    /* Stat Cards */
    .stat-box {
        background: white;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        border-left: 5px solid var(--primary-color);
    }
</style>

<div class="admin-wrapper">
    <div class="container pb-5">
        
        {{-- BREADCRUMB & HEADER --}}
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <h2 class="fw-800 mb-1">Manage Experiences</h2>
                <p class="text-muted">You have total <strong>{{ $experiences->count() }}</strong> travel stories.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="{{ route('admin.experiences.create') }}" class="btn btn-info text-white rounded-pill px-4 py-2 shadow-sm fw-bold">
                    <i class="bi bi-plus-lg me-2"></i>Tambah Pengalaman
                </a>
            </div>
        </div>

        {{-- ALERT SUCCESS --}}
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- TABLE CARD --}}
        <div class="card card-table">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">ID</th>
                            <th>Info Destinasi</th>
                            <th>Lokasi</th>
                            <th>Ringkasan Cerita</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($experiences as $exp)
                        <tr>
                            <td class="text-center text-muted fw-bold">#{{ $exp->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($exp->image)
                                        <img src="{{ asset('storage/' . $exp->image) }}" class="img-admin me-3" style="width: 80px; height: 50px;">
                                    @else
                                        <div class="img-admin me-3 bg-light d-flex align-items-center justify-content-center" style="width: 80px; height: 50px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark">{{ $exp->title }}</div>
                                        <small class="text-muted">Updated: {{ $exp->updated_at->format('d M Y') }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info rounded-pill px-3">
                                    <i class="bi bi-geo-alt-fill me-1"></i> {{ $exp->location }}
                                </span>
                            </td>
                            <td class="text-secondary small">
                                {{ \Illuminate\Support\Str::limit($exp->description, 60) }}
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.experiences.show', $exp->id) }}" class="btn-action bg-info text-white" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.experiences.edit', $exp->id) }}" class="btn-action bg-warning text-white" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.experiences.destroy', $exp->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action bg-danger text-white" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-folder2-open display-4 d-block mb-3"></i>
                                Belum ada data pengalaman
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ url('/') }}" class="text-decoration-none text-muted fw-bold small">
                <i class="bi bi-arrow-left me-1"></i> KEMBALI KE BERANDA
            </a>
        </div>
    </div>
</div>
@endsection