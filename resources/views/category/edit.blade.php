@extends('layouts.template.main')
@section('title', 'Edit Device')

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Form Edit category</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('category.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama category</label>
                            <input type="text" class="form-control" id="name" name="name" required
                                value="{{ $category->name }}">
                        </div>
                        <input type="hidden" name="user_id" value="{{ $category->user_id }}">
                        <div>
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="{{ route('category.index') }}" class="btn btn-light">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
