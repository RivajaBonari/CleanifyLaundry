<!-- OFFCANVAS CART -->
<div class="offcanvas offcanvas-start offcanvas-cart" tabindex="-1" id="cartSidebar">

    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Keranjang Anda</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">

        @if(session('cart') && count(session('cart')) > 0)

            @foreach(session('cart') as $item)
                <div class="d-flex align-items-center mb-3 p-2 border rounded">

                    <img src="{{ $item['photo'] ?? asset('assets/img/default-service.png') }}"
                        width="60" height="60"
                        style="object-fit:cover; border-radius:10px;">

                    <div class="ms-3" style="flex:1;">
                        <h6 class="mb-1">{{ $item['name'] }}</h6>
                        <small class="text-muted">{{ $item['quantity'] }} x Rp{{ number_format($item['price']) }}</small>
                    </div>

                    <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                        @csrf
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>

                </div>
            @endforeach

            <!-- TOTAL -->
            <div class="d-flex justify-content-between fw-bold mt-3">
                <span>Total:</span>
                <span>Rp{{ number_format($total) }}</span>
            </div>

            <!-- CHECKOUT -->
            <a href="{{ route('checkout') }}" class="btn btn-primary w-100 mt-3">Checkout</a>

        @else

            <div class="text-center mt-5">
                <img src="https://cdn-icons-png.flaticon.com/512/4555/4555971.png"
                     width="120" class="mb-3 opacity-50">
                <p class="text-muted">Keranjang masih kosong</p>
            </div>

        @endif

    </div>
</div>
