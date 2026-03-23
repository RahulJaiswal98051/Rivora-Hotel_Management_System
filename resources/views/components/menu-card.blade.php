<div class="card position-relative h-100 soft-shadow hover-up-2 transition-all">
    
    <div class="position-relative overflow-hidden card-img-top">
        <img 
            src="{{ asset('storage/menu/' . $menu->image) }}" 
            class="card-img-top w-100" 
            alt="{{ $menu->name }}" 
            style="height: 250px; object-fit: cover;"
        >
        
        <div class="position-absolute top-2 end-2">
            <span class="badge bg-success fs-14 px-3 py-2 font-weight-500 rounded-pill">
                {{ $menu->status }}
            </span>
        </div>
    </div>

    <div class="card-body d-flex flex-column p-4">

        <h5 class="card-title font-weight-700 mb-2 fs-5 text-dark lh-base">
            {{ $menu->name }}
        </h5>

        <p class="card-text text-muted small mb-3 leading-relaxed whitespace-normal break-words flex-grow-1">
            {{ $menu->description }}
        </p>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="h4 font-weight-700 text-primary mb-0">
                ${{ number_format($menu->price, 2) }}
            </span>
        </div>

        <form id="cart-form-{{ $menu->id }}" action="{{ route('cart.add', $menu->id) }}" method="POST">
            @csrf
            <input type="hidden" name="quantity" value="1">
            
            <button type="submit" 
                class="add-to-cart bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white w-full py-3 px-6 font-semibold rounded-xl shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 text-lg">
                <i class="ti ti-plus me-2"></i>Add to Cart
            </button>
        </form>

    </div>
</div>