@extends('includes.layout')

@section('content')
<br><br><br>
<!-- Page Title -->
{{-- <div class="page-title parallax parallax-1 items">
    <div class="opacy_bg_60">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="display-4 font-weight-900 text-white mb-3 animate__animated animate__fadeInDown">Order Confirmed!</h1>
                    <div class="breadcrumbs">
                        <ul class="d-flex justify-content-center flex-wrap p-0 mb-0">
                            <li class="font-16"><a href="{{ url('/') }}" class="text-white-50">Home <i class="ti-angle-right fs-4 ms-1"></i></a></li>
                            <li class="font-16 text-white active">Order #{{ $order->id }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}

<!-- Success Section -->
<section class="section py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <!-- Animated Check Icon -->
                <div class="icon-box huge style-1 mx-auto mb-5 animate__animated animate__zoomIn">
                    <i class="fas fa-check-circle text-success fa-5x mb-4"></i>
                </div>
                <h2 class="display-5 font-weight-bold mb-4 animate__animated animate__fadeInUp">Thank You for Your Order!</h2>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> Order #{{ $order->id }} for <strong>Table {{ $order->table_number }}</strong> has been placed. Your order is now <span class="badge bg-warning text-dark fs-6">{{ ucfirst($order->status) }}</span> and sent to the kitchen.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <p class="lead text-muted mb-5 animate__animated animate__fadeIn">Estimated preparation time: <strong>15-20 minutes</strong>. Feel free to add more items or relax while we prepare your meal.</p>
            </div>
        </div>
    </div>
</section>

<!-- Order Summary Card -->
<section class="section pb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 animate__animated animate__fadeInUp">
                    <div class="card-header bg-primary text-white text-center py-4">
                        <h4 class="mb-0"><i class="fas fa-receipt me-2"></i>Order Summary #{{ $order->id }}</h4>
                    </div>
                    <div class="card-body p-0">
                        <!-- Items List -->
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item</th>
                                        <th class="text-end">Qty</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->menu->name ?? 'Item' }}</strong>
                                            @if($item->menu->description)
                                            <br><small class="text-muted">{{ Str::limit($item->menu->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td class="text-end">{{ $item->quantity }}</td>
                                        <td class="text-end">${{ number_format($item->menu->price ?? 0, 2) }}</td>
                                        <td class="text-end font-weight-bold">${{ number_format(($item->menu->price ?? 0) * $item->quantity, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="table-dark">
                                    {{-- <tr>
                                        <th colspan="3" class="text-end">Subtotal:</th>
                                        <th class="text-end h4 mb-0">${{ number_format($order->total_amount, 2) }}</th>
                                    </tr> --}}
                                    <tr class="border-top">
                                        <th colspan="3" class="text-end h3 fw-bold text-success pt-3">Grand Total:</th>
                                        <th class="text-end h2 mb-0 fw-bold text-success pt-3">${{ number_format($order->total_amount, 2) }}</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                    </div>
                    <div class="card-footer bg-light text-center py-4">
                        <p class="text-muted mb-3">Order placed on {{ $order->created_at->format('M d, Y g:i A') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Action Buttons -->
{{-- <section class="section py-4 bg-gradient-primary text-white">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 text-center">
                <h5 class="mb-4">What would you like to do next?</h5>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('menu.index') }}" class="btn btn-light btn-lg px-4 animate__animated animate__pulse animate__infinite">
                        <i class="fas fa-plus me-2"></i>Add More Items
                    </a>
                    <a href="{{ route('cart.index') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-shopping-cart me-2"></i>View Cart
                    </a>
                    <a href="{{ url('/') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="fas fa-home me-2"></i>Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</section> --}}

<!-- Add Animate.css CDN if not present (assume it is, or add to layout) -->
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endpush

@push('scripts')
<script>
    // Simple confetti effect on load
    document.addEventListener('DOMContentLoaded', function() {
        // You can add canvas confetti here if CDN added
    });
</script>
@endpush

