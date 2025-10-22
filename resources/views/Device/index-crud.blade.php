@extends('layouts.template.main')

@section('title', 'Manajemen Device')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Manajemen Data Device</h5>
                </div>
                <div class="card-body">
                    {{-- Tombol Tambah Data --}}
                    <div class="mb-3">
                        <a href="{{ route('Device.create') }}" class="btn btn-primary">
                            Tambah Device Baru <i class="ri-add-line align-middle"></i>
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table-bordered mb-0 table align-middle" id="dataTable">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">NO</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Nama Device</th>
                                    <th scope="col">ID Unit (IMEI)</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($devices as $device)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $device->created_at->format('d F Y') }}</td>
                                        <td>{{ $device->name }}</td>
                                        <td>{{ $device->device_id }}</td>
                                        <td><span class="badge bg-success-subtle text-success">Aktif</span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <a href="{{ route('Device.edit', $device->id) }}"
                                                    class="btn btn-sm btn-soft-warning">Edit</a>

                                                <form action="{{ route('Device.destroy', $device->id) }}" method="POST"
                                                    class="m-0" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-soft-danger"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus Device ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data Device.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
@endsection
