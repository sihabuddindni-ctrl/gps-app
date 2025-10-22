@extends('layouts.template.main')

@section('title', 'Dashboard')

{{-- Menambahkan CSS khusus untuk Peta Leaflet di halaman ini --}}
@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map {
            height: 520px;
            width: 100%;
            border-radius: 5px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col">
                <div class="h-100">
                    {{-- BAGIAN SELAMAT DATANG (TETAP SAMA) --}}
                    <div class="row mb-3 pb-1">
                        <div class="col-12">
                            <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                <div class="flex-grow-1">
                                    <h4 class="fs-16 fw-medium fst-italic text-dark mb-1">Selamat Datang,</h4>
                                    <h1 class="display-8 fw-semibold text-primary">
                                        {{ auth()->user()->name }} 🥳🎉
                                    </h1>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- BAGIAN 4 KARTU STATISTIK (DIGANTI TOTAL) --}}
                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total
                                                Perangkat</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary text-primary mb-4"><span
                                                    class="counter-value" data-target="{{ $totalDevices ?? 0 }}">0</span>
                                            </h4>
                                            <a href="{{ route('Device.index') }}" class="text-decoration-underline">Lihat
                                                semua </a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-primary-subtle fs-3 rounded">
                                                <i class="ri-hard-drive-2-line text-primary"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate bg-success">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-white-50 text-truncate mb-0">Perangkat
                                                Online</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-4 text-white"><span
                                                    class="counter-value" data-target="{{ $onlineDevices ?? 0 }}"></span>
                                            </h4>
                                            <a href="#map" class="text-decoration-underline text-white-50">Lihat di
                                                peta</a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title fs-3 rounded bg-white bg-opacity-25">
                                                <i class="ri-broadcast-line text-white"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Perangkat
                                                Offline</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary text-danger mb-4"><span
                                                    class="counter-value">{{ $offlineDevices }}</span>
                                            </h4>
                                            <a href="{{ route('Device.index', ['status' => 'offline']) }}"
                                                class="text-decoration-underline">Periksa
                                                status</a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-danger-subtle fs-3 rounded">
                                                <i class="ri-wifi-off-line text-danger"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Notifikasi
                                                Hari Ini</p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary text-warning mb-4"><span
                                                    class="counter-value">{{ $alertsToday }}</span>
                                            </h4>
                                            <a href="{{ route('Notifications.index') }}"
                                                class="text-decoration-underline">Lihat laporan</a>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-warning-subtle fs-3 rounded">
                                                <i class="ri-alarm-warning-line text-warning"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> {{-- BAGIAN KONTEN UTAMA (PETA & AKTIVITAS) --}}
                    <div class="row">
                        <div class="col-xl-8">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Peta Lokasi Real-Time</h4>
                                </div>
                                <div class="card-body p-2">
                                    <div id="map"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="card card-height-100">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Aktivitas Terbaru</h4>
                                </div>
                                <div class="card-body p-0">
                                    <div class="list-group list-group-flush">
                                        @forelse ($recentActivities as $activity)
                                            <div class="list-group-item list-group-item-action">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0">
                                                        <i class="ri-history-line fs-18"></i>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h6 class="fs-14 mb-1">{{ $activity->action }}</h6>
                                                        <p class="fs-12 text-muted mb-0">
                                                            {{ $activity->created_at->diffForHumans() }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="py-4 text-center">
                                                <p class="text-muted mb-0">Belum ada aktivitas terbaru.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Script untuk Peta Leaflet --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Inisialisasi Peta (TANPA setView awal)
            var map = L.map('map');

            // 2. Tambahkan Layer Peta dari OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            // --- BAGIAN BARU UNTUK LOKASI SAAT INI ---

            // 3. Fungsi jika lokasi berhasil ditemukan
            function onLocationFound(e) {
                var radius = e.accuracy / 2;
                // Arahkan peta ke lokasi pengguna dengan zoom 13
                map.setView(e.latlng, 13);
                // Tambahkan marker di lokasi pengguna
                L.marker(e.latlng).addTo(map)
                    .bindPopup("Anda berada di sini").openPopup();
                // Tambahkan lingkaran akurasi
                L.circle(e.latlng, radius).addTo(map);
            }

            // 4. Fungsi jika lokasi GAGAL ditemukan
            function onLocationError(e) {
                alert(e.message);
                // Jika gagal, arahkan ke lokasi default (Indonesia)
                map.setView([-2.548926, 118.0148634], 5);
            }

            // 5. Minta lokasi pengguna
            map.on('locationfound', onLocationFound);
            map.on('locationerror', onLocationError);
            map.locate({
                setView: false,
                maxZoom: 16
            }); // Minta lokasi, tapi jangan langsung setView

            // --- AKHIR BAGIAN BARU ---

            // Kode untuk menampilkan marker perangkat GPS Anda (TETAP SAMA)
            function updateMarkers() {
                fetch('{{ route('devices.locations') }}')
                    .then(response => response.json())
                    .then(devices => {
                        devices.forEach(device => {
                            if (device.latitude && device.longitude) {
                                var marker = L.marker([device.latitude, device.longitude]).addTo(map);
                                marker.bindPopup(
                                    `<b>Nama Perangkat:</b> ${device.name}<br>` +
                                    `<b>Status:</b> ${device.status}`
                                );
                            }
                        });
                    })
                    .catch(error => console.error('Error fetching device locations:', error));
            }

            // Panggil fungsi untuk marker perangkat
            updateMarkers();
        });
    </script>
@endpush
