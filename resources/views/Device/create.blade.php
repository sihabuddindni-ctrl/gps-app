@extends('layouts.template.main')
@section('title', 'Tambah Device Baru')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Form Tambah Device</h5>
                </div>
                <div class="card-body">
                    {{-- <form action="{{ route('Device.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Device</label>
                            <input type="text" class="form-control" id="name" name="name" required
                                placeholder="Contoh: Mobil Avanza B 1234 ABC">
                        </div>
                        <div class="mb-3">
                            <label for="device_id" class="form-label">ID Unik (IMEI)</label>
                            <input type="text" class="form-control" id="device_id" name="device_id" required
                                placeholder="Masukkan 15 digit IMEI">
                        </div>
                        <input type="hidden" name="user_id" value="1">
                        <div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('Device.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form> --}}
                    <form action="{{ route('Device.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Device</label>
                            <input type="text" class="form-control" id="name" name="name" required
                                placeholder="Contoh: Mobil Avanza B 1234 ABC">
                        </div>
                        <div class="mb-3">
                            <label for="device_id" class="form-label">ID Unik (IMEI)</label>
                            <input type="text" class="form-control" id="device_id" name="device_id" required
                                placeholder="Masukkan 15 digit IMEI">
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('Device.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
