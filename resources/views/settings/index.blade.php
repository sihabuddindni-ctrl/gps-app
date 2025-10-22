@extends('layouts.template.main')

@section('title', 'Pengaturan')

@section('content')
    {{-- Bagian Judul Halaman dan Breadcrumb --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Pengaturan</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Pengaturan</li>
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
                    <h5 class="card-title mb-0">Pusat Pengaturan</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">

                        {{-- Pengaturan Tampilan --}}
                        <a href="javascript:void(0);" id="setting-theme-toggler"
                            class="list-group-item list-group-item-action">
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs me-3 flex-shrink-0">
                                    <div class="avatar-title bg-secondary-subtle text-secondary fs-20 rounded">
                                        <i class="ri-moon-line"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Tampilan</h6>
                                    <p class="text-muted mb-0">Ubah tema aplikasi menjadi mode terang atau gelap.</p>
                                </div>
                            </div>
                        </a>

                        {{-- Item 2: Pengaturan Profil --}}
                        <a href="{{ route('userprofile.index') }}" class="list-group-item list-group-item-action">
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs me-3 flex-shrink-0">
                                    <div class="avatar-title bg-success-subtle text-success fs-20 rounded">
                                        <i class="ri-user-line"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Profil Pengguna</h6>
                                    <p class="text-muted mb-0">Ubah nama, bio, alamat, dan foto profil.</p>
                                </div>
                            </div>
                        </a>

                        {{-- Item 1: Pengaturan Notifikasi --}}
                        <a href="{{ route('settings.notifications') }}" class="list-group-item list-group-item-action">
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs me-3 flex-shrink-0">
                                    <div class="avatar-title bg-primary-subtle text-primary fs-20 rounded">
                                        <i class="ri-notification-3-line"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Notifikasi</h6>
                                    <p class="text-muted mb-0">Atur batas kecepatan, peringatan geofence, dan lainnya.</p>
                                </div>
                            </div>
                        </a>

                        {{-- Pengaturan Bahasa --}}
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs me-3 flex-shrink-0">
                                    <div class="avatar-title bg-info-subtle text-info fs-20 rounded">
                                        <i class="ri-global-line"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Bahasa</h6>
                                    <p class="text-muted mb-0">Pilih bahasa yang ingin Anda gunakan di aplikasi.</p>
                                </div>
                            </div>
                        </a>

                        {{-- Item 3: Pengaturan Keamanan --}}
                        <a href="#" class="list-group-item list-group-item-action">
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs me-3 flex-shrink-0">
                                    <div class="avatar-title bg-danger-subtle text-danger fs-20 rounded">
                                        <i class="ri-lock-password-line"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Keamanan Akun</h6>
                                    <p class="text-muted mb-0">Ganti password Anda secara berkala.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Ketika item 'Tampilan' di halaman settings di-klik
        $('#setting-theme-toggler').on('click', function(e) {
            e.preventDefault(); // Mencegah link melakukan aksi default

            // Cari tombol mode terang/gelap yang asli di header dan "klik" secara virtual
            $('.light-dark-mode').click();
        });
    });
</script>
@endpush
