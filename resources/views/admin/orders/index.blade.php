@extends('admin.layout')

@section('title', 'Manage Orders')

@section('content')
<div class="data-table">
    <div class="table-header">
        <h3>Manage Incoming Orders</h3>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Table#</th>
                <th>Total ($)</th>
                <th>Status</th>
                <th>Time</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td><strong>Table {{ $order->table_number }}</strong></td>
                    <td>${{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        <span class="badge 
                            @if($order->status == 'pending') badge-pending 
                            @elseif($order->status == 'Preparing') badge-preparing 
                            @elseif($order->status == 'Served') badge-served 
                            @else badge-cancelled @endif
                        ">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td>{{ $order->created_at->format('M d, g:i A') }}</td>
                    <td>
                        <a href="{{ route('staff.order.bill', $order->id) }}" target="_blank" class="btn-admin btn-admin-secondary btn-sm" title="View Order Details">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
            @if($orders->isEmpty())
                <tr>
                    <td colspan="6" class="text-center">No orders placed yet.</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection
