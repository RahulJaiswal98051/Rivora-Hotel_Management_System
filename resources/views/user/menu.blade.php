@extends('includes.layout')

@section('content')
<br><br><br>
<!-- Page Title -->
{{-- <div class="page-title parallax parallax-1">
    <div class="opacy_bg_60">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h1 class="display-4 font-weight-900 text-white mb-3">Our Menu</h1>
                    <div class="breadcrumbs">
                        <ul class="d-flex justify-content-center flex-wrap p-0 mb-0">
                            <li class="font-16"><a href="{{ url('/') }}" class="text-white-50">Home <i class="ti-angle-right fs-4 ms-1"></i></a></li>
                            <li class="font-16 text-white active">Menu</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
<!-- Page Title End -->

<div class="section pt-4 pb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 text-center mb-5">
                <div class="section-title dark p-0">
                    {{-- <span class="font-18 font-weight-500 text-primary text-uppercase mb-2 ls-2 d-block">Menu Categories</span> --}}
                    <h2 class="font-48 font-weight-700 mb-0">Delicious Dishes</h2>
                </div>
            </div>
        </div>

        <!-- Category Filter Tabs -->
        @if($menus->keys()->count() > 0)
        <div class="row mb-5">
            <div class="col-12">
                <ul class="nav nav-pills justify-content-center mb-4" id="menu-tabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="all-tab" data-bs-toggle="pill" data-bs-target="#all" type="button" role="tab">All</button>
                    </li>
                    @foreach($menus->keys() as $category)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="{{ Str::slug($category) }}-tab" data-bs-toggle="pill" data-bs-target="#{{ Str::slug($category) }}" type="button" role="tab">{{ $category }}</button>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        <!-- Menu Content -->
        <div class="row">
            <div class="col-12">
                <div class="tab-content" id="menu-tab-content">
                    <!-- All Tab -->
                    <div class="tab-pane fade show active" id="all" role="tabpanel">
                        @foreach($menus as $category => $items)
                            <div class="row mb-5">
                                <div class="col-12">
                                    <h3 class="font-weight-700 text-dark mb-4 text-capitalize border-primary border-start border-5 ps-3">{{ $category }}</h3>
                                </div>
                                @foreach($items as $menu)
                                    @if($menu->status === 'available')
                                        <div class="col-lg-4 col-md-6 mb-4">
                                            <x-menu-card :menu="$menu" />
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endforeach
                    </div>

                    <!-- Category Tabs -->
@foreach($menus->keys() as $category)
                    @php $availableItems = $menus[$category]->filter(fn($menu) => $menu->status === 'available'); @endphp
                    @if($availableItems->count() > 0)
                    <div class="tab-pane fade" id="{{ Str::slug($category) }}" role="tabpanel">
                        <div class="row mb-5">
                            <div class="col-12">
                                <h3 class="font-weight-700 text-dark mb-4 text-capitalize">{{ $category }}</h3>
                            </div>
                            @foreach($availableItems as $menu)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <x-menu-card :menu="$menu" />
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cart Modal -->
<div class="modal fade" id="cartModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Item Added!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Item added to cart successfully!</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cart add confirmation
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const badge = document.querySelector('.cart-badge');
                    if (badge) {
                        badge.textContent = data.cartCount;
                        badge.classList.remove('d-none');
                    }
                    
                    const mobileBadge = document.querySelector('.mobile-cart-count');
                    if (mobileBadge) {
                        mobileBadge.textContent = data.cartCount;
                    }

                    new bootstrap.Modal(document.getElementById('cartModal')).show();
                }
            })
            .catch(error => console.error('Error adding to cart:', error));
        });
    });
});
</script>
@endpush

