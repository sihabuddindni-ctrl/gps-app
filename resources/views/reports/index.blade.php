@extends('layouts.template.main')

@section('title', 'Laporan Perjalanan')

@section('content')
    {{-- Bagian Judul Halaman dan Breadcrumb --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Laporan Riwayat Perjalanan</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Laporan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian Form Filter --}}
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Filter Laporan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('reports.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="device_id" class="form-label">Pilih Device</label>
                                    <select class="form-select" name="device_id" id="device_id" required>
                                        <option value="" disabled selected>-- Pilih Salah Satu --</option>
                                        @foreach ($devices as $device)
                                            {{-- Menjaga filter tetap terpilih setelah submit --}}
                                            <option value="{{ $device->id }}"
                                                {{ request('device_id') == $device->id ? 'selected' : '' }}>
                                                {{ $device->name }}
                                                {{-- Tampilkan nama pemilik jika Anda login sebagai admin --}}
                                                @if (Auth::user()->role == 'Admin' && $device->user)
                                                    ({{ $device->user->name }})
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">Dari Tanggal & Waktu</label>
                                    <input type="datetime-local" class="form-control" id="start_date" name="start_date"
                                        value="{{ request('start_date') }}" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">Sampai Tanggal & Waktu</label>
                                    <input type="datetime-local" class="form-control" id="end_date" name="end_date"
                                        value="{{ request('end_date') }}" required>
                                </div>
                            </div>
                            <div class="col-md-3 align-self-end">
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-primary w-100">Tampilkan Laporan</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian Hasil Laporan --}}
    @if (isset($locations))
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Hasil Laporan Perjalanan</h5>
                    </div>
                    <div class="card-body">
                        @if ($locations->count() > 0)
                            <div class="table-responsive">
                                <table class="table-bordered table-striped table align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Waktu</th>
                                            <th>Latitude</th>
                                            <th>Longitude</th>
                                            <th>Kecepatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($locations as $location)
                                            <tr>
                                                {{-- Sesuaikan 'tracked_at' jika nama kolom waktu Anda berbeda --}}
                                                <td>{{ \Carbon\Carbon::parse($location->tracked_at)->format('d M Y, H:i:s') }}
                                                </td>
                                                <td>{{ $location->latitude }}</td>
                                                <td>{{ $location->longitude }}</td>
                                                <td>{{ $location->speed ?? 0 }} km/jam</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            {{-- Tampilan jika data tidak ditemukan --}}
                            <div class="py-4 text-center">
                                <div class="avatar-lg mx-auto mb-4">
                                    <div class="avatar-title bg-light-subtle text-primary fs-24 rounded-circle">
                                        <i class="ri-search-line"></i>
                                    </div>
                                </div>
                                <h6>Data Perjalanan Tidak Ditemukan</h6>
                                <p class="text-muted">Tidak ada riwayat perjalanan untuk device dan rentang waktu yang
                                    dipilih.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection
