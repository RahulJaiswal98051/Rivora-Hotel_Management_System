@extends('staff.layout')

@section('title', 'Orders - Staff Dashboard')

@section('content')
<!-- Success Message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif


<!-- Filter Tabs -->
<div class="mb-4">
    <div class="flex bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

        <a href="{{ route('staff.orders') }}" class="flex-1 py-2.5 px-6 text-sm font-medium text-center transition-all duration-200 {{ request()->has('filter') ? 'bg-gray-100 text-gray-700 hover:bg-gray-200 hover:text-gray-900' : 'bg-amber-500 text-white hover:bg-amber-600 ring-2 ring-amber-500 ring-offset-2' }} focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
            All Orders
        </a>


        <a href="{{ route('staff.orders') }}?filter=pending" class="flex-1 py-2.5 px-6 text-sm font-medium text-center transition-all duration-200 {{ request('filter') == 'pending' ? 'bg-amber-500 text-white hover:bg-amber-600 ring-2 ring-amber-500 ring-offset-2' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 hover:text-gray-900' }} focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
            <i class="fas fa-clock"></i> Pending
        </a>
        <a href="{{ route('staff.orders') }}?filter=preparing" class="flex-1 py-2.5 px-6 text-sm font-medium text-center transition-all duration-200 {{ request('filter') == 'preparing' ? 'bg-amber-500 text-white hover:bg-amber-600 ring-2 ring-amber-500 ring-offset-2' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 hover:text-gray-900' }} focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
            <i class="fas fa-fire"></i> Preparing
        </a>
        <a href="{{ route('staff.orders') }}?filter=served" class="flex-1 py-2.5 px-6 text-sm font-medium text-center transition-all duration-200 {{ request('filter') == 'served' ? 'bg-amber-500 text-white hover:bg-amber-600 ring-2 ring-amber-500 ring-offset-2' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 hover:text-gray-900' }} focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
            <i class="fas fa-check-circle"></i> Served
        </a>
        <a href="{{ route('staff.orders') }}?filter=cancelled" class="flex-1 py-2.5 px-6 text-sm font-medium text-center transition-all duration-200 {{ request('filter') == 'cancelled' ? 'bg-amber-500 text-white hover:bg-amber-600 ring-2 ring-amber-500 ring-offset-2' : 'bg-gray-100 text-gray-700 hover:bg-gray-200 hover:text-gray-900' }} focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
            <i class="fas fa-times-circle"></i> Cancelled
        </a>

    </div>

</div>


<!-- Orders Table -->
<div class="data-table">
    <div class="table-header">
        <h3><i class="fas fa-shopping-cart"></i> 

            @if(request('filter') == 'pending')
                Pending Orders
            @elseif(request('filter') == 'preparing')
                Preparing Orders
            @elseif(request('filter') == 'served')
                Served Orders
            @elseif(request('filter') == 'cancelled')
                Cancelled Orders
            @else
                All Orders
            @endif

        </h3>
        <span class="badge badge-info">{{ $orders->count() }} orders</span>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Table</th>
                <th>Items</th>
                <th>Total</th>
                <th>Date & Time</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td><strong>#{{ $order->id }}</strong></td>
                    <td>
                        <span class="table-status">
                            <i class="fas fa-chair"></i> Table {{ $order->table_number }}
                        </span>
                    </td>
                    <td>
                        @php
                            $itemCount = $order->orderItems->sum('quantity');
                        @endphp
                        {{ $itemCount }} item(s)
                    </td>
                    <td><strong>${{ number_format($order->total_amount, 2) }}</strong></td>
                    <td>
                        {{ $order->created_at->format('h:i A') }}
                        <br>
                        <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                    </td>
                    <td>
                        <form action="{{ route('staff.orders.update', $order->id) }}" method="POST" class="status-form">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="status-select {{ $order->status }}" onchange="this.form.submit()">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Preparing" {{ $order->status == 'Preparing' ? 'selected' : '' }}>Preparing</option>
                                <option value="Served" {{ $order->status == 'Served' ? 'selected' : '' }}>Served</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <div class="order-actions">
                           
                            <a href="{{ route('staff.order.bill', $order->id) }}" target="_blank" class="btn-action btn-print" title="Print Bill">
                                <i class="fas fa-print"></i>
                        </div>

                    </td>
                </tr>
                
                <!-- Order Detail Modal -->
                <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1" aria-labelledby="orderModalLabel{{ $order->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="orderModalLabel{{ $order->id }}">Order #{{ $order->id }} Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p><strong>Table:</strong> Table {{ $order->table_number }}</p>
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
                                    <div class="col-md-6">
                                        <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                                        <p><strong>Time:</strong> {{ $order->created_at->format('h:i A') }}</p>
                                    </div>
                                </div>
                                <hr>
                                <h6>Order Items:</h6>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-inbox" style="font-size: 48px; color: #ccc;"></i>
                        <p class="mt-2">No orders found</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

