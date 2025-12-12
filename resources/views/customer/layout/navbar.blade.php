<!-- NAVBAR CLEANIFY -->

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">
            <strong>Cleanify</strong><span> ✨</span>
        </a>


        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto flex-wrap">
                <li class="nav-item"><a class="nav-link" href="{{ route('customer.dashboard') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('customer.pesanan') }}">Pesanan</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Kontak</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Tentang Kami</a></li>
            </ul>

            <ul class="navbar-nav align-items-center flex-wrap">
                @auth
                    @php
                        $cartItems = \App\Models\CartItem::where('user_id', Auth::id())->with('service')->get();
                        $cartCount = $cartItems->sum('quantity');
                        $total = $cartItems->sum(fn($i) => $i->service->price * $i->quantity);
                    @endphp
                @endauth

                <li class="nav-item me-2 position-relative">
                    <a href="javascript:void(0)" class="nav-icon" data-bs-toggle="offcanvas"
                        data-bs-target="#cartSidebar">
                        <i class="ti ti-shopping-cart"></i>
                        @auth
                            @if ($cartCount > 0)
                                <span class="badge bg-danger position-absolute top-0 start-100 translate-middle"
                                    style="font-size:0.7rem;">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        @endauth
                    </a>
                </li>

                @guest
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="btn-login"><i class="ti ti-login"></i> Masuk</a>
                    </li>
                @endguest

                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                            data-bs-toggle="dropdown">
                            <img src="{{ Auth::user()->profile_photo_url ?? asset('assets/images/products/s1.jpg') }}"
                                class="rounded-circle" width="32" height="32">
                            <span class="ms-2">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" data-bs-toggle="offcanvas"
                                    data-bs-target="#profileSidebar">
                                    <i class="ti ti-user fs-6"></i> My Profile
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="px-3">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger w-100">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </div>


</nav>

<!-- OFFCANVAS CART -->

<div class="offcanvas offcanvas-end" tabindex="-1" id="cartSidebar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Keranjang Anda</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        @auth
            @if ($cartItems->count() > 0)
                <div class="p-2">
                    @foreach ($cartItems as $item)
                        <div id="cart-item-{{ $item->id }}"
                            class="d-flex align-items-center mb-3 p-2 border rounded flex-wrap">
                            <img src="{{ asset('uploads/services/' . ($item->service->image ?? 'default.png')) }}"
                                width="60" height="60" style="object-fit:cover; border-radius:10px;">
                            <div class="ms-2 flex-1 min-w-50">
                                <h6 class="mb-1">{{ $item->service->name }}</h6>
                                <div class="d-flex align-items-center mb-1">
                                    <button class="btn btn-sm btn-outline-secondary btn-decrease"
                                        data-id="{{ $item->id }}">-</button>
                                    <span class="mx-2 fw-bold quantity"
                                        id="qty-{{ $item->id }}">{{ $item->quantity }}</span>
                                    <button class="btn btn-sm btn-outline-primary btn-increase"
                                        data-id="{{ $item->id }}">+</button>
                                </div>
                                <small class="text-muted d-block">Rp{{ number_format($item->service->price) }}</small>
                            </div>
                        </div>
                    @endforeach


                    <div class="d-flex justify-content-between fw-bold mt-2">
                        <span>Total:</span>
                        <span id="cart-total">Rp{{ number_format($total) }}</span>
                    </div>

                    <a href="{{ route('checkout.page') }}" class="btn btn-primary w-100">Checkout</a>


                </div>
            @else
                <div class="text-center mt-5 px-2">
                    <img src="https://cdn-icons-png.flaticon.com/512/4555/4555971.png" width="120"
                        class="mb-3 opacity-50">
                    <p class="text-muted">Keranjang masih kosong</p>
                </div>
            @endif
        @endauth
        @guest
            <p class="text-center mt-4 text-muted px-2">Silakan login untuk melihat keranjang.</p>
        @endguest
    </div>


</div>


<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}">
</script>
<script>
    const csrfToken = "{{ csrf_token() }}";
    const checkoutUrl = "{{ route('checkout') }}";
</script>



<script src="{{ asset('assets/js/cart.js') }}"></script>
<script src="{{ asset('assets/js/review.js') }}"></script>
