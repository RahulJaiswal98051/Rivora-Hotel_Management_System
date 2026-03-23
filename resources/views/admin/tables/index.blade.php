@extends('admin.layout')

@section('title', 'Manage Tables')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="data-table">
    <div class="table-header">
        <h3>Manage Tables</h3>
        <a href="{{ route('tables.create') }}" class="btn-admin btn-admin-primary">
            <i class="fas fa-plus"></i> Add New Table
        </a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Table Number</th>
                <th>QR URL</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tables as $table)
                <tr>
                    <td>{{ $table->id }}</td>
                    <td>Table {{ $table->T_number }}</td>
                    <td><small>{{ $table->qr_code }}</small></td>
                    <td>
                        <span class="badge @if($table->status == 'available') bg-success @elseif($table->status == 'occupied') bg-danger @else bg-warning @endif">
                            {{ ucfirst($table->status ?? 'Unknown') }}
                        </span>
                    </td>
                    <td>
                        <button type="button" class="btn-admin btn-admin-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#qrModal{{ $table->id }}">
                            <i class="fas fa-qrcode"></i> View QR
                        </button>

                        <!-- Modal -->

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
                                        <p class="mb-3"><strong>Status:</strong> <span class="badge @if($table->status == 'available') bg-success @elseif($table->status == 'occupied') bg-danger @else bg-warning @endif">{{ ucfirst($table->status ?? 'Unknown') }}</span></p>
                                    </div>
                                    <div class="flex justify-center space-x-3 pb-6">
                                        <a href="{{ route('tables.qr.view', $table->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 mb-3" target="_blank">Print</a>
                                        {{-- <a href="{{ route('tables.qr', $table->id) }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 mb-3">Download PDF</a> --}}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('tables.destroy', $table->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-admin btn-admin-danger btn-sm" onclick="return confirm('Are you sure you want to delete this table?');">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
