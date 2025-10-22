@extends('layouts.template.main')

@section('title', 'Inventory')

@section('content')
    <div class="container-fluid">
        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Manajemen Data Inventory</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Users</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inventory Table -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <!-- Header: Title + Button -->
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Daftar Inventory</h5>
                        <a href="{{ route('Inventory.create') }}" class="btn btn-primary">
                            <i class="ri-add-line me-1 align-bottom"></i> Tambah Inventory
                        </a>
                    </div>

                    <!-- Table -->
                    <div class="card-body">
                        <div class="buttons-datatables">
                            <table id="Inventory-table" class="table-bordered style= table-striped table"
                                style="width:100%">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 10px">
                                            <div class="form-check">
                                                <input class="form-check-input fs-15" type="checkbox" id="checkAll" />
                                            </div>
                                        </th>
                                        <th>SR No.</th>
                                        <th>Kode Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Kategori</th>
                                        <th>Jumlah</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($inventories as $item)
                                        <tr>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input fs-15" type="checkbox" name="selected[]"
                                                        value="{{ $item->id }}" />
                                                </div>
                                            </td>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->kode_barang }}</td>
                                            <td>{{ $item->item_name }}</td>
                                            <td>{{ $item->category?->name ?? '-' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>{{ $item->location ?? '-' }}</td>
                                            <td>
                                                @if ($item->status == 'available')
                                                    <span class="badge bg-success">Available</span>
                                                @elseif ($item->status == 'unavailable')
                                                    <span class="badge bg-danger">Unavailable</span>
                                                @else
                                                    <span class="badge bg-secondary">Unknown</span>
                                                @endif
                                            </td>
                                            <td class="text-nowrap text-center">
                                                <a href="{{ route('Inventory.edit', $item->id) }}"
                                                    class="btn btn-sm btn-soft-warning me-1 align-middle">Edit</a>
                                                <form action="{{ route('Inventory.destroy', $item->id) }}" method="POST"
                                                    class="d-inline align-middle">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-soft-danger align-middle"
                                                        onclick="return confirm('Apakah Anda yakin ingin menghapus device ini?')">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#Inventory-table').DataTable({
                responsive: true,
                language: {
                    search: "Cari:",
                    lengthMenu: "Lihat Data _MENU_ ",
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
                    targets: [0, 8]
                }]
            });

            // Select/Deselect all checkboxes
            $('#checkAll').click(function() {
                $('input[name="selected[]"]').prop('checked', this.checked);
            });
        });
    </script>
@endpush
