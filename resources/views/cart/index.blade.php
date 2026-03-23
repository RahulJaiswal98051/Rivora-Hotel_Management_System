@extends('includes.layout')

@section('content')
<!-- Page Title -->
<br><br><br><br>
<div class="page-title parallax parallax-1">
    <div class="opacy_bg_60">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="display-4 font-weight-900 text-black mb-3">Order Cart</h1>
                    <div class="breadcrumbs">
                        {{-- <ul class="d-flex justify-content-center flex-wrap p-0 mb-0">
                            <li class="font-16"><a href="{{ url('/') }}" class="text-black-50">Home <i class="ti-angle-right fs-4 ms-1"></i></a></li>
                            <li class="font-16"><a href="{{ route('menu.index') }}" class="text-black-50">Menu <i class="ti-angle-right fs-4 ms-1"></i></a></li>
                            <li class="font-16 text-black active">Cart</li>
                        </ul> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Title End -->

<div class="section pt-5 pb-5">
    <div class="container">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                    <svg class="fill-current h-6 w-6" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                {{ session('error') }}
                <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                    <svg class="fill-current h-6 w-6" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </button>
            </div>
        @endif

        @php
            $cart = session('cart', []);
            $total = 0;
            $itemCount = count($cart);
        @endphp

        @if(empty($cart))
            <div class="row justify-content-center">
                <div class="col-md-8 text-center py-5">
                    <i class="fas fa-shopping-cart fa-5x text-muted mb-4"></i>
                    <h3 class="text-muted mb-3">Your cart is empty</h3>
                    <p class="text-muted mb-4">Looks like you haven't added anything to your cart yet.</p>
                    <div class="flex gap-4 justify-center">
                        <a href="{{ route('menu.index') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-lg font-semibold shadow-lg transition-all duration-200 text-lg inline-flex items-center">
                            Continue Order
                        </a>
                        @if(isset($currentOrders) && $currentOrders->isNotEmpty())
                            <button type="button" class="border border-blue-500 hover:bg-blue-500 text-blue-500 hover:text-white px-8 py-4 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200 text-lg inline-flex items-center" data-bs-toggle="modal" data-bs-target="#ordersModal" title="View your active orders">
                                <i class="fas fa-list me-2"></i>Ordered
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @else
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-md">
                            <thead class="bg-gray-800">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Item</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Price</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Quantity</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Total</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($cart as $id => $item)
                                    @php
                                        $subtotal = $item['price'] * $item['quantity'];
                                        $total += $subtotal;
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item['name'] }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($item['price'], 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <form action="{{ route('cart.update', $id) }}" method="POST" class="inline-flex items-center border border-gray-300 rounded-md shadow-sm overflow-hidden bg-white">
                                                @csrf
                                                @method('PATCH')
                                                <button type="button" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 transition-colors focus:outline-none border-r border-gray-300" onclick="const input = this.nextElementSibling; if(input.value > 1) { input.value--; input.form.submit(); }">
                                                    <i class="fas fa-minus text-xs"></i>
                                                </button>
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="w-16 px-2 py-1 text-center bg-transparent focus:outline-none border-none text-sm font-medium m-0" onchange="this.form.submit()" style="-moz-appearance: textfield; box-shadow: none;">
                                                <button type="button" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 transition-colors focus:outline-none border-l border-gray-300" onclick="const input = this.previousElementSibling; input.value++; input.form.submit();">
                                                    <i class="fas fa-plus text-xs"></i>
                                                </button>
                                                <style>
                                                    input[type=number]::-webkit-inner-spin-button, 
                                                    input[type=number]::-webkit-outer-spin-button { 
                                                        -webkit-appearance: none; 
                                                        margin: 0; 
                                                    }
                                                </style>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">${{ number_format($subtotal, 2) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-1 rounded-md text-sm font-semibold shadow-sm hover:shadow-md transition-all duration-200" onclick="return confirm('Remove this item?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-50 border-t-2 border-gray-200">
                                    <td colspan="3" class="px-6 py-4 text-right font-bold text-xl">Total:</td>
                                    <td class="px-6 py-4 font-bold text-xl text-green-600">${{ number_format($total, 2) }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="flex gap-3 justify-end mt-6">
                        <a href="{{ route('menu.index') }}" class="border border-gray-400 hover:bg-gray-400 text-gray-700 hover:text-white px-8 py-3 rounded-lg font-semibold shadow-sm hover:shadow-md transition-all duration-200">
                            Continue Order
                        </a>
                        @if(isset($currentOrders) && $currentOrders->isNotEmpty())
                            <button type="button" class="border border-blue-500 hover:bg-blue-500 text-blue-500 hover:text-white px-8 py-3 rounded-lg font-semibold shadow-sm hover:shadow-md transition-all duration-200" data-bs-toggle="modal" data-bs-target="#ordersModal" title="View your active orders">
                                <i class="fas fa-list me-2"></i>My Orders
                            </button>
                        @endif
                        <form action="{{ route('cart.checkout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-10 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-200 text-lg inline-flex items-center gap-2">
                                <i class="fas fa-credit-card"></i>Place Order
                            </button>
                        </form>
                    </div>

                    @if(session('table_number'))
                        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg mt-4">
                            <i class="fas fa-info-circle me-2"></i>
                            Table: {{ session('table_number') }}
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Orders Modal -->
<div class="modal fade" id="ordersModal" tabindex="-1" aria-labelledby="ordersModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header border-b bg-gray-50">
                <h5 class="modal-title text-xl font-bold" id="ordersModalLabel">Your Active Orders (Table {{ session('table_number') ?? 'N/A' }})</h5>
                <button type="button" class="text-gray-400 hover:text-gray-600" data-bs-dismiss="modal">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                @if(isset($currentOrders) && $currentOrders->isNotEmpty())
                    @foreach($currentOrders as $order)
                        <div class="bg-white border border-gray-200 rounded-lg shadow-sm mb-4 overflow-hidden">
                            <div class="bg-gray-100 px-4 py-3 border-b">
                                <div class="flex justify-between items-center">
                                    <strong class="text-lg">Order #{{ $order->id }}</strong>
                                    <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">${{ number_format($order->total_amount, 2) }}</span>
                                </div>
                                <small class="block text-gray-500">{{ $order->created_at->format('M d, H:i') }}</small>
                            </div>
                            <div class="p-0">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Item</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                            @foreach($order->orderItems as $item)
                                                @php $itemTotal = $item->quantity * ($item->menu->price ?? 0); @endphp
                                                <tr>
                                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->menu->name ?? 'Item unavailable' }}</td>
                                                    <td class="px-6 py-4 text-right text-sm text-gray-900">{{ $item->quantity }}</td>
                                                    <td class="px-6 py-4 text-right text-sm text-gray-900">${{ number_format($item->menu->price ?? 0, 2) }}</td>
                                                    <td class="px-6 py-4 text-right text-sm font-bold text-gray-900">${{ number_format($itemTotal, 2) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        ̶  </div>
                    @endforeach
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-clipboard-list fa-3x text-gray-400 mb-4"></i>
                        <p class="text-gray-500 text-lg">No active orders for this table yet.</p>
                    </div>
                @endif
            </div>
            <div class="modal-footer border-t bg-gray-50">
                <button type="button" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-semibold shadow-sm hover:shadow-md transition-all duration-200" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

@endsection
