@extends('layouts.main')

@section('title', 'Detail Pengalaman')

@section('content')

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Detail Pengalaman</h4>
                </div>
                <div class="card-body">

                    <div class="mb-4">
                        <img src="{{ asset('images/experiences/' . $experience->image) }}" 
                             alt="{{ $experience->title }}" 
                             class="img-fluid rounded">
                    </div>

                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">ID</th>
                            <td>{{ $experience->id }}</td>
                        </tr>
                        <tr>
                            <th>Judul</th>
                            <td>{{ $experience->title }}</td>
                        </tr>
                        <tr>
                            <th>Lokasi</th>
                            <td>{{ $experience->location }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td style="white-space: pre-wrap;">{{ $experience->description }}</td>
                        </tr>
                        <tr>
                            <th>Nama File Gambar</th>
                            <td>{{ $experience->image }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat</th>
                            <td>{{ $experience->created_at->format('d F Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Terakhir Diupdate</th>
                            <td>{{ $experience->updated_at->format('d F Y H:i') }}</td>
                        </tr>
                    </table>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('admin.experiences.index') }}" class="btn btn-secondary">
                            ← Kembali
                        </a>
                        <div>
                            <a href="{{ route('admin.experiences.edit', $experience->id) }}" class="btn btn-warning">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('admin.experiences.destroy', $experience->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection