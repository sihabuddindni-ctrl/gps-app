@extends('layouts.template.main')

@section('title', 'Semua Notifikasi')

@section('content')
    {{-- Bagian Judul Halaman dan Breadcrumb --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Semua Notifikasi</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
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
                    <h5 class="card-title mb-0">Riwayat Notifikasi</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @forelse ($notifications as $notification)
                            <div class="list-group-item list-group-item-action">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 avatar-xs me-3">
                                        <span class="avatar-title bg-warning-subtle text-warning rounded-circle fs-16">
                                            <i class="bx bx-error"></i>
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mt-0 mb-1 fs-14 fw-semibold">{{ $notification->data['device_name'] ?? 'Peringatan' }}</h6>
                                        <p class="mb-1">{{ $notification->data['message'] ?? 'Anda memiliki notifikasi baru.' }}</p>
                                        <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                            <span><i class="mdi mdi-clock-outline"></i> {{ $notification->created_at->diffForHumans() }}</span>
                                        </p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        {{-- Tombol Hapus (akan kita fungsikan nanti jika Anda mau) --}}
                                        <form action="{{ route('Notifications.destroy', $notification->id) }}" method="POST" onsubmit="return confirm('Hapus notifikasi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-ghost-danger">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <div class="avatar-lg mx-auto mb-4">
                                    <div class="avatar-title bg-light-subtle text-primary fs-24 rounded-circle">
                                        <i class="bx bx-bell-off"></i>
                                    </div>
                                </div>
                                <h6>Tidak ada notifikasi.</h6>
                            </div>
                        @endforelse
                    </div>

                    {{-- Menampilkan Paginasi / Penomoran Halaman (jika notifikasi lebih dari 10) --}}
                    <div class="d-flex justify-content-end mt-3">
                        {{ $notifications->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection