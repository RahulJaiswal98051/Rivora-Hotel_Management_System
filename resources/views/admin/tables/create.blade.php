@extends('admin.layout')

@section('title', 'Add New Table')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="data-table">
    <div class="table-header">
        <h3>Add New Table</h3>
    </div>
    <div class="p-4">
        <form action="{{ route('tables.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="T_number" class="form-label">Table Number</label>
                        <input type="number" name="T_number" id="T_number" class="form-control" required placeholder="e.g. 5">
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn-admin btn-admin-primary">
                    <i class="fas fa-save"></i> Save Table
                </button>
                <a href="{{ route('tables.index') }}" class="btn-admin btn-admin-secondary">
                    <i class="fas fa-arrow-left"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
