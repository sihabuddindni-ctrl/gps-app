@extends('layouts.template.main')

@section('content')
    <div class="container">
        <h2 class="mb-4">Tambah Inventory</h2>

        <form action="{{ route('Inventory.store') }}" method="POST">
            @csrf
            {{-- Baris 1: Kode & Nama Barang --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="kode_barang" class="form-label">Kode Barang</label>
                    <input type="text" name="kode_barang" id="kode_barang" class="form-control"
                        value="{{ old('kode_barang') }}" required>
                </div>
                <div class="col-md-6">
                    <label for="nama_barang" class="form-label">Nama Barang</label>
                    <input type="text" name="nama_barang" id="nama_barang" class="form-control"
                        value="{{ old('nama_barang') }}" required>
                </div>
            </div>

            {{-- Baris 2: Kategori & Jumlah --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select name="category_id" id="category_id" class="form-select">
                        <option value="" selected disabled>-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="quantity" class="form-label">Jumlah</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" value="{{ old('quantity') }}"
                        required min="1">
                </div>
            </div>

            {{-- Baris 3: Lokasi & Status --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="location" class="form-label">Lokasi</label>
                    <input type="text" name="location" id="location" class="form-control" value="{{ old('location') }}">
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                        <option value="unavailable" {{ old('status') == 'unavailable' ? 'selected' : '' }}>Unavailable
                        </option>
                    </select>
                </div>
            </div>

            {{-- Baris 4: Deskripsi --}}
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>

            {{-- Tombol --}}
            <div class="d-flex justify-content-start gap-2">
                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('Inventory.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
