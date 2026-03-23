
<header class="header-light transparent">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="de-flex">
                        <div class="de-flex-col">
                            <!-- logo begin -->
                            <div id="logo">
                                <a href="{{ url('/') }}">
                                    <img class="logo-main" src="{{ url('templete/images/logo-black.webp') }}" alt="" >
                                    <img class="logo-scroll" src="{{ url('templete/images/logo-black.webp') }}" alt="" >
                                    <img class="logo-mobile" src="{{ url('templete/images/logo-black.webp') }}" alt="" >
                                </a>
                            </div>
                            <!-- logo close -->
                        </div>

                        <div class="de-flex-col">
                            <div class="de-flex-col header-col-mid">
                                <ul id="mainmenu">
                                    <li><a class="menu-item" href="{{ url('/') }}">Home</a>
                                    </li>
                                    <li><a class="menu-item" href="{{ route('menu.index') }}">Menu</a></li>
                                    
                                    <!-- Mobile only menu items -->
                                    <li class="d-block d-lg-none"><a class="menu-item" href="{{ route('cart.index') }}">Cart (<span class="mobile-cart-count">{{ count(session('cart', [])) }}</span>)</a></li>
                                    @if (Auth::check())
                                        <li class="d-block d-lg-none"><a class="menu-item" href="{{ route('logout') }}">Logout</a></li>
                                    @else
                                        <li class="d-block d-lg-none"><a class="menu-item" href="{{ route('login') }}">Login</a></li>
                                    @endif
                                </ul>
                            </div>
                        </div>

                        <div class="de-flex-col">
                        <div class="menu_side_area">
                               @php $cartCount = count(session('cart', [])); @endphp
                                <div class="btn-main fx-slide hover-white me-2 position-relative">
                                        <a href="{{ route('cart.index') }}" class="no-hover-effect d-flex align-items-center text-white text-decoration-none">
                                            <i class="fas fa-shopping-cart me-1"></i>
                                            <span class="visually-hidden">cart items</span>
                                        </a>
                                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full px-2 py-1 min-w-[20px] flex items-center justify-center cart-badge {{ $cartCount > 0 ? '' : 'd-none' }}">
                                            {{ $cartCount > 0 ? $cartCount : 0 }}
                                        </span>
                                    </div>
                                <div class="btn-main fx-slide hover-white"><span>@if (Auth::check())<a href="{{ route('logout') }}">Logout @else<a href="{{ route('login') }}">Login</a>@endif</span></a>
                                <span id="menu-btn"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
