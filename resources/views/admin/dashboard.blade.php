@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-utensils"></i>
        </div>
        <div class="stat-info">
            <h3>{{ \App\Models\Menu::count() }}</h3>
            <p>Total Menu Items</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-chair"></i>
        </div>
        <div class="stat-info">
            <h3>{{ \App\Models\Table::count() }}</h3>
            <p>Total Tables</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-info">
            <h3>{{ \App\Models\Order::count() }}</h3>
            <p>Total Orders</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon info">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stat-info">
            <h3>${{ number_format(\App\Models\Order::sum('total_amount'), 2) }}</h3>
            <p>Total Revenue</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="stats-grid">
    <a href="{{ route('menu.create') }}" class="stat-card" style="text-decoration: none;">
        <div class="stat-icon primary">
            <i class="fas fa-plus-circle"></i>
        </div>
        <div class="stat-info">
            <h3 style="font-size: 18px; line-height: 1.2;">Add Menu <br>Item</h3>
        </div>
    </a>
    
    <a href="{{ route('tables.create') }}" class="stat-card" style="text-decoration: none;">
        <div class="stat-icon success">
            <i class="fas fa-plus-square"></i>
        </div>
        <div class="stat-info">
            <h3 style="font-size: 18px; line-height: 1.2;">Add New <br>Table</h3>
        </div>
    </a>
    
    <a href="{{ route('tables.index') }}" class="stat-card" style="text-decoration: none;">
        <div class="stat-icon warning">
            <i class="fas fa-chair"></i>
        </div>
        <div class="stat-info">
            <h3 style="font-size: 18px; line-height: 1.2;">View <br>Tables</h3>
        </div>
    </a>
    
    <a href="{{ route('tables.index') }}" class="stat-card" style="text-decoration: none;">
        <div class="stat-icon info">
            <i class="fas fa-qrcode"></i>
        </div>
        <div class="stat-info">
            <h3 style="font-size: 18px; line-height: 1.2;">Table QR <br>Codes</h3>
        </div>
    </a>
</div>

<!-- Recent Orders & Tables -->
    <div class="flex flex-wrap -mx-4">
    <!-- Recent Orders -->
    <div class="w-full lg:w-1/2 px-4 mb-4">
        <div class="data-table">
            <div class="table-header">
                <h3>Recent Orders</h3>
                <a href="{{ route('admin.orders') }}" class="btn-admin btn-admin-secondary">View All</a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Table</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $recentOrders = \App\Models\Order::latest()->take(5)->get();
                    @endphp
                    @forelse($recentOrders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>Table {{ $order->table_number }}</td>
                            <td>${{ number_format($order->total_amount, 2) }}</td>
                            <td>
                                <span class="badge 
                                    @if($order->status == 'pending') badge-pending 
                                    @elseif($order->status == 'Preparing') badge-preparing
                                    @elseif($order->status == 'Served') badge-served
                                    @else badge-cancelled @endif
                                ">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No orders yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Tables Overview -->
    <div class="w-full lg:w-1/2 px-4 mb-4">
        <div class="data-table">
            <div class="table-header">
                <h3>Tables Overview</h3>
                <a href="{{ route('tables.index') }}" class="btn-admin btn-admin-secondary">Manage</a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Table Number</th>
                        <th>QR Code</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $tables = \App\Models\Table::latest()->take(5)->get();
                    @endphp
                    @forelse($tables as $table)
                        <tr>
                            <td>{{ $table->id }}</td>
                            <td>Table {{ $table->T_number }}</td>
                            <td>
                                <button type="button" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-gray-600 border border-transparent rounded-lg shadow-sm hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-colors" data-bs-toggle="modal" data-bs-target="#qrModal{{ $table->id }}">
                                    <i class="fas fa-qrcode"></i> View
                                </button>
                            </td>
                            <td>
                                <form action="{{ route('tables.destroy', $table->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center ml-1 px-3 py-1.5 text-xs font-medium text-white bg-red-600 border border-transparent rounded-lg shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors" onclick="return confirm('Are you sure?');">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        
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
                                        <a href="{{ route('tables.qr.view', $table->id) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 mb-3" target="_blank">Print</a>
                                        {{-- <a href="{{ route('tables.qr', $table->id) }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 mb-3">Download PDF</a> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No tables yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Menu Items Preview -->
<div class="data-table">
    <div class="table-header">
        <h3>Menu Items Overview</h3>
        <div>
            <a href="{{ route('menu.create') }}" class="btn-admin btn-admin-primary">
                <i class="fas fa-plus"></i> Add New Item
            </a>
        </div>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @php
                $menuItems = \App\Models\Menu::latest()->take(5)->get();
            @endphp
            @forelse($menuItems as $menu)
                <tr>
                    <td>{{ $menu->id }}</td>
                    <td>{{ $menu->name }}</td>
                    <td>{{ ucfirst($menu->category) }}</td>
                    <td>${{ number_format($menu->price, 2) }}</td>
                    <td>
                        <span class="badge {{ $menu->status == 'available' ? 'badge-served' : 'badge-cancelled' }}">
                            {{ ucfirst($menu->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('menu.edit', $menu->id) }}" class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-white bg-blue-600 border border-transparent rounded-lg shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('menu.destroy', $menu->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center ml-1 px-3 py-1.5 text-xs font-medium text-white bg-red-600 border border-transparent rounded-lg shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-colors" onclick="return confirm('Are you sure?');">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No menu items yet</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

