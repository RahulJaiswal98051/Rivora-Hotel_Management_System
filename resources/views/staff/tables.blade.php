@extends('staff.layout')

@section('title', 'Tables - Staff Dashboard')

@section('content')
<!-- Success Message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Stats Cards -->
<div class="stats-grid mb-4">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-chair"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $tables->count() }}</h3>
            <p>Total Tables</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $tables->where('status', 'available')->count() }}</h3>
            <p>Available</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-user"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $tables->where('status', 'occupied')->count() }}</h3>
            <p>Occupied</p>
        </div>
    </div>
</div>

<!-- Tables Grid -->
<div class="row">
    @forelse($tables as $table)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="data-table">
                <div class="table-header">
                    <h3><i class="fas fa-chair"></i> Table {{ $table->T_number }}</h3>
                    <span class="table-status">
                        <span class="status-dot {{ $table->status ?? 'available' }}"></span>
                        {{ ucfirst($table->status ?? 'available') }}
                    </span>
                </div>
                <div class="p-3">
                    <div class="mb-3">
                        <label class="form-label">Update Status:</label>
                        <form action="{{ route('staff.tables.update', $table->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select" onchange="this.form.submit()">
                                <option value="available" {{ ($table->status ?? 'available') == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="occupied" {{ ($table->status ?? '') == 'occupied' ? 'selected' : '' }}>Occupied</option>
                                <option value="reserved" {{ ($table->status ?? '') == 'reserved' ? 'selected' : '' }}>Reserved</option>
                            </select>
                        </form>
                    </div>
                    <div class="text-center">
                        <button type="button" class="btn btn-admin btn-admin-secondary" data-bs-toggle="modal" data-bs-target="#qrModal{{ $table->id }}">
                            <i class="fas fa-qrcode"></i> View QR Code
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- QR Modal -->
        <div class="modal fade" id="qrModal{{ $table->id }}" tabindex="-1" aria-labelledby="qrModalLabel{{ $table->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-dark text-center">
                    <div class="modal-header">
                        <h5 class="modal-title" id="qrModalLabel{{ $table->id }}">Table {{ $table->T_number }} QR Code</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3 d-flex justify-content-center">
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(250)->generate(route('table.menu', $table->id)) !!}
                        </div>
                        <p>Scan to view the menu and order</p>
                    </div>
                    <div class="flex justify-center space-x-3 pb-6">
                        <a href="{{ route('tables.qr.view', $table->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 mb-3" target="_blank">
                            <i class="fas fa-print ml-2 -mr-1 h-4 w-4">  </i>  Print
                        </a>
                        {{-- <a href="{{ route('tables.qr', $table->id) }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 mb-3">
                            <i class="fas fa-download ml-2 -mr-1 h-4 w-4"></i> Download PDF
                        </a> --}}
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5">
                <i class="fas fa-chair" style="font-size: 64px; color: #ccc;"></i>
                <p class="mt-3">No tables available</p>
            </div>
        </div>
    @endforelse
</div>
@endsection

