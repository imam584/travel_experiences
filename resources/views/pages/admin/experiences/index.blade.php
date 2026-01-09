@extends('layouts.main')

@section('title', 'Admin - Manage Experiences')

@section('content')
<div class="container my-5">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Manage Travel Experiences</h2>
        <a href="{{ route('admin.experiences.create') }}" class="btn btn-primary">
            + Tambah Pengalaman Baru
        </a>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- TABLE --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th width="5%">ID</th>
                    <th width="15%">Gambar</th>
                    <th width="20%">Judul</th>
                    <th width="15%">Lokasi</th>
                    <th width="30%">Deskripsi</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @forelse ($experiences as $exp)
                <tr>
                    <td class="text-center">{{ $exp->id }}</td>

                    {{-- GAMBAR --}}
                    <td class="text-center">
                        @if($exp->image)
                            <img src="{{ asset('storage/' . $exp->image) }}"
                                 alt="{{ $exp->title }}"
                                 class="img-thumbnail"
                                 style="width:110px; height:70px; object-fit:cover;">
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </td>

                    <td>{{ $exp->title }}</td>
                    <td>{{ $exp->location }}</td>

                    {{-- DESKRIPSI --}}
                    <td>
                        {{ \Illuminate\Support\Str::limit($exp->description, 80) }}
                    </td>

                    {{-- AKSI --}}
                    <td class="text-center">
                        <div class="d-grid gap-1">
                            <a href="{{ route('admin.experiences.show', $exp->id) }}"
                               class="btn btn-sm btn-info">
                                👁️ Detail
                            </a>

                            <a href="{{ route('admin.experiences.edit', $exp->id) }}"
                               class="btn btn-sm btn-warning">
                                ✏️ Edit
                            </a>

                            <form action="{{ route('admin.experiences.destroy', $exp->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        Belum ada data pengalaman perjalanan
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{-- BACK --}}
    <div class="mt-4">
        <a href="{{ url('/') }}" class="btn btn-secondary">
            ← Kembali ke Home
        </a>
    </div>

</div>
@endsection
