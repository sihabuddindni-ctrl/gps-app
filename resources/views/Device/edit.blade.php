@extends('layouts.template.main')
@section('title', 'Edit Device')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Form Edit Device</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('Device.update', $device) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Device</label>
                            <input type="text" class="form-control" id="name" name="name" required
                                value="{{ $device->name }}">
                        </div>
                        <div class="mb-3">
                            <label for="device_id" class="form-label">ID Unik (IMEI)</label>
                            <input type="text" class="form-control" id="device_id" name="device_id" required
                                value="{{ $device->device_id }}">
                        </div>
                        <input type="hidden" name="user_id" value="{{ $device->user_id }}">
                        <div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('Device.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
