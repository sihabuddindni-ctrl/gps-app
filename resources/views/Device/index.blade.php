@extends('layouts.template.main')

@section('title', 'Manajemen Device')

@section('content')
    {{-- Bagian Breadcrumb (Judul Halaman) --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Manajemen Data Device</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        {{-- Sedikit perbaikan: Seharusnya Device bukan Users --}}
                        <li class="breadcrumb-item active">Device</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    {{-- Bagian Tabel Utama --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                {{-- Kita pindahkan Judul dan Tombol Tambah ke sini agar sejajar --}}
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Daftar Device</h5>
                    <a href="{{ route('Device.create') }}" class="btn btn-success btn-sm">
                        <i class="ri-add-line me-1 align-bottom"></i> Tambah Device
                    </a>
                </div>
                <div class="card-body">
                    <div class="buttons-datatables">
                        <table id="deviceTable" class="table-bordered style= table-striped table" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th>NO</th>
                                    <th>Tanggal</th>
                                    <th>Nama Pengguna</th>
                                    <th>Nama Device</th>
                                    <th>ID Unit (IMEI)</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($devices as $device)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $device->created_at->format('d F Y') }}</td>
                                        <td>{{ $device->user->name ?? 'User Dihapus' }}</td>
                                        <td>{{ $device->name }}</td>
                                        <td>{{ $device->device_id }}</td>
                                        <td><span class="badge bg-success-subtle text-success">Aktif</span></td>
                                        <td class="text-nowrap text-center">
                                            <a href="{{ route('Device.edit', $device->id) }}"
                                                class="btn btn-sm btn-soft-warning me-1 align-middle">Edit</a>
                                            <form action="{{ route('Device.destroy', $device->id) }}" method="POST"
                                                class="d-inline align-middle">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-soft-danger align-middle"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus Device ini?')">
                                                    Hapus
                                                </button>
                                            </form>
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

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#deviceTable').DataTable({
                responsive: true,
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>><"row"<"col-sm-12"tr>><"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan Data _MENU_ ",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "→",
                        previous: "←"
                    },
                    zeroRecords: "Data tidak ditemukan"
                },
                columnDefs: [{
                    orderable: false,
                    targets: [5]
                }]
            });
        });
    </script>
@endpush
