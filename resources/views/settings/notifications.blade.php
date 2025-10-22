@extends('layouts.template.main')

@section('title', 'Pengaturan Notifikasi')

@section('content')
    {{-- Bagian Judul Halaman dan Breadcrumb --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Pengaturan Notifikasi</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('settings.index') }}">Pengaturan</a></li>
                        <li class="breadcrumb-item active">Notifikasi</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian Konten --}}
    <div class="row">
        <div class="col-lg-12">

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Atur Peringatan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="speed_limit" class="form-label">Batas Kecepatan (km/jam)</label>
                                    {{-- Input ini akan menampilkan data dari database --}}
                                    <input type="number" class="form-control" id="speed_limit" name="speed_limit"
                                        value="{{ old('speed_limit', $user->profile->speed_limit ?? 80) }}"
                                        placeholder="Contoh: 80">
                                    <div class="form-text">
                                        Notifikasi "Overspeed" akan dikirim jika kecepatan device melebihi angka ini.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                            <a href="{{ route('settings.index') }}" class="btn btn-light">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
