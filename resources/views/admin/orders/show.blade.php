@extends('admin.layout')

@section('title', 'Order Details - #{{ $order->id }}')

@section('content')
<div class="data-table">
    <div class="table-header d-flex justify-content-between align-items-center">
        <div>
            <h3>Order Details <span class="badge 
                @if($order->status == 'pending') badge-pending 
                @elseif($order->status == 'Preparing') badge-preparing 
                @elseif($order->status == 'Served') badge-served 
                @else badge-cancelled @endif
            ">#{{ $order->id }}</span></h3>
        </div>
        <div>
            <a href="{{ route('admin.orders') }}" class="btn-admin btn-admin-secondary">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="info-card">
                <h5><i class="fas fa-info-circle"></i> Order Information</h5>
                <ul class="list-unstyled">
                    <li><strong>Table:</strong> Table {{ $order->table_number ?? 'N/A' }}</li>
                    <li><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</li>
                    <li><strong>Status:</strong> 
                        <span class="badge 
                            @if($order->status == 'pending') badge-pending 
                            @elseif($order->status == 'Preparing') badge-preparing 
                            @elseif($order->status == 'Served') badge-served 
                            @else badge-cancelled @endif
                        ">{{ ucfirst($order->status) }}</span>
                    </li>
                    <li><strong>Created:</strong> {{ $order->created_at->format('M d, Y g:i A') }}</li>
                    <li><strong>Customer:</strong> Walk-in Guest</li>
                </ul>
            </div>
        </div>
    </div>

    <h5><i class="fas fa-utensils"></i> Order Items ({{ $order->orderItems->count() }})</h5>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($order->orderItems as $item)
                <tr>
                    <td>
                        <strong>{{ $item->menu->name ?? 'N/A' }}</strong>
                        @if($item->menu->description)
                        <br><small class="text-muted">{{ Str::limit($item->menu->description, 50) }}</small>
                        @endif
                    </td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->unit_price, 2) }}</td>
                    <td>${{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No items in this order.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($order->notes)
    <div class="mt-4">
        <h6><i class="fas fa-sticky-note"></i> Special Notes</h6>
        <div class="alert alert-info">{{ $order->notes }}</div>
    </div>
    @endif
</div>
@endsection

