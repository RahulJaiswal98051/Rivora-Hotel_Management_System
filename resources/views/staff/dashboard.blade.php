@extends('staff.layout')

@section('title', 'Staff Dashboard')

@section('content')
<!-- Success Message -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $pendingOrders }}</h3>
            <p>Pending Orders</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon info">
            <i class="fas fa-fire"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $preparingOrders }}</h3>
            <p>Preparing</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $servedOrders }}</h3>
            <p>Served Today</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stat-info">
            <h3>${{ number_format($todayRevenue, 2) }}</h3>
            <p>Today's Revenue</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <a href="{{ route('staff.orders') }}" class="quick-action-card">
        <i class="fas fa-list"></i>
        <h4>All Orders</h4>
        <p>View & manage orders</p>
    </a>
    <a href="{{ route('staff.tables') }}" class="quick-action-card">
        <i class="fas fa-chair"></i>
        <h4>Tables</h4>
        <p>View table status</p>
    </a>
    <a href="{{ route('staff.orders') }}?filter=pending" class="quick-action-card">
        <i class="fas fa-exclamation-circle"></i>
        <h4>Pending</h4>
        <p>View pending orders</p>
    </a>
    <a href="{{ route('staff.orders') }}?filter=preparing" class="quick-action-card">
        <i class="fas fa-fire"></i>
        <h4>In Kitchen</h4>
        <p>Orders being prepared</p>
    </a>
</div>

<!-- Active Orders Table -->
<div class="data-table">
    <div class="table-header">
        <h3><i class="fas fa-shopping-cart"></i> Today's Orders</h3>
        <a href="{{ route('staff.orders') }}" class="btn-admin btn-admin-secondary">
            <i class="fas fa-eye"></i> View All Orders
        </a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Table</th>
                <th>Items</th>
                <th>Total</th>
                <th>Time</th>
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
                            $items = \App\Models\OrderItem::where('order_id', $order->id)->get();
                            $itemCount = $items->sum('quantity');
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
                          <a href="{{ route('staff.order.bill', $order->id) }}" target="_blank" class="btn-action btn-view">
                                <i class="fas fa-eye"></i> 
                            </a>
                            <a href="{{ route('staff.order.bill', $order->id) }}" target="_blank" class="btn-action btn-print" title="Print Bill">
                                <i class="fas fa-print"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                
                <!-- Order Detail Modal -->
                <div class="modal fade" id="orderModal{{ $order->id }}" tabindex="-1" aria-labelledby="orderModalLabel{{ $order->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="orderModalLabel{{ $order->id }}">Order #{{ $order->id }} Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <p><strong>Table:</strong> {{ $order->table_number }}</p>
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
                                {{-- <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Qty</th>
                                            <th>Price</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $orderItems = \App\Models\OrderItem::where('order_id', $order->id)->with('menu')->get(); @endphp
                                        @forelse($orderItems as $item)
                                            <tr>
                                                <td>{{ $item->menu->name ?? $item->menu_name ?? 'Item' }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>${{ number_format($item->menu->price ?? $item->price, 2) }}</td>
                                                <td>${{ number_format(($item->menu->price ?? $item->price) * $item->quantity, 2) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">No items found</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end">Total:</th>
                                            <th>${{ number_format($order->total_amount, 2) }}</th>
                                        </tr>
                                    </tfoot>
                                </table> --}}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-inbox" style="font-size: 48px; color: #ccc;"></i>
                        <p class="mt-2">No orders yet today</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Table Overview Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="data-table">
            <div class="table-header">
                <h3><i class="fas fa-chair"></i> Table Overview</h3>
                <a href="{{ route('staff.tables') }}" class="btn-admin btn-admin-secondary">
                    <i class="fas fa-eye"></i> Manage Tables
                </a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Table</th>
                        <th>Status</th>
                        <th>QR Code</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $tables = \App\Models\Table::orderBy('T_number', 'asc')->get();
                    @endphp
                    @forelse($tables->take(6) as $table)
                        <tr>
                            <td><strong>Table {{ $table->T_number }}</strong></td>
                            <td>
                                <span class="table-status">
                                    <span class="status-dot {{ $table->status ?? 'available' }}"></span>
                                    {{ ucfirst($table->status ?? 'available') }}
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#tableQrModal{{ $table->id }}">
                                    <i class="fas fa-qrcode"></i> View QR
                                </button>
                            </td>
                        </tr>
                        
                        <!-- QR Modal -->
                        <div class="modal fade" id="tableQrModal{{ $table->id }}" tabindex="-1" aria-labelledby="tableQrModalLabel{{ $table->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content text-dark text-center">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="tableQrModalLabel{{ $table->id }}">Table {{ $table->T_number }} QR Code</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="mb-3 d-flex justify-content-center">
                                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(250)->generate(route('table.menu', $table->id)) !!}
                                        </div>
                                        <p>Scan to view the menu and order</p>
                                    </div>
                                    <div class="flex justify-center space-x-3 pb-6">
                                        <a href="{{ route('tables.qr.view', $table->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 mb-3" target="_blank">Print</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center">No tables available</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

