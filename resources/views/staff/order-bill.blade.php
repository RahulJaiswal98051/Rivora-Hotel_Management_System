@extends('staff.layout')

@section('title', 'Order Bill')

@section('content')
<div class="print-container">
    <div class="print-actions text-center mb-6 print:hidden">
        <button onclick="window.print()" class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200 ml-2 inline-flex items-center gap-2">
            <i class="fas fa-print"></i> Print Bill
        </button>
        <a href="{{ route('staff.dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200 ml-2 inline-flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <div class="bill-header text-center mb-4">
        <img src="{{ url('templete/images/logo-black.webp') }}" alt="Hotel Logo" class="logo-bill mb-3 mx-auto d-block" style="max-width: 150px; height: auto;">
        <h2>Hotel Management System</h2>
        <p>Restaurant Bill</p>
        <hr>
    </div>

    <div class="bill-info mb-4">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                <p><strong>Table:</strong> Table {{ $order->table_number }}</p>
                <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                <p><strong>Time:</strong> {{ $order->created_at->format('h:i A') }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge 
                        @if($order->status == 'pending') badge-pending 
                        @elseif($order->status == 'Preparing') badge-preparing
                        @elseif($order->status == 'Served') badge-served
                        @else badge-cancelled @endif
                    ">
                        {{ ucfirst($order->status) }}
                    </span>
                </p>
            </div>
            <div class="col-md-6 text-end">
                <p><strong>Bill Generated:</strong>  {{ \Carbon\Carbon::now('Asia/Kathmandu')->format('Y-m-d H:i') }}</p>
            </div>
        </div>
    </div>

    <div class="bill-items">
        <h5>Order Items:</h5>
        <table class="table table-bordered table-sm">
            <thead class="table-dark">
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($order->orderItems as $item)
                    <tr>
                        <td>{{ $item->menu->name ?? 'Item not found' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ number_format($item->menu->price ?? 0, 2) }}</td>
                        <td>${{ number_format(($item->menu->price ?? 0) * $item->quantity, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No items</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="table-info fw-bold">
                    <th colspan="3" class="text-end">Total Amount:</th>
                    <th>${{ number_format($order->total_amount, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="bill-footer text-center mt-4">
        <p>Thank you for dining with us!</p>
        <p>Please pay at the counter</p>
    </div>
</div>

<style>
.print-container {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    font-family: Arial, sans-serif;
}

.bill-header h2 {
    color: #333;
    margin-bottom: 0;
}

.bill-header p {
    color: #666;
    margin: 5px 0;
}

.bill-info p {
    margin-bottom: 5px;
}

.table th, .table td {
    padding: 8px 12px;
    vertical-align: middle;
}

.bill-footer {
    color: #666;
}

@media print {
    .print-actions {
        display: none !important;
    }
    
    body * {
        visibility: hidden;
    }
    
    .print-container, .print-container * {
        visibility: visible;
    }
    
    .print-container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 0 !important;
        margin: 0;
    }
    
    .table {
        font-size: 12px;
    }
}
</style>
@endsection
