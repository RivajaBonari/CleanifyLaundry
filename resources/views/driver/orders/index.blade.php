@extends('driver.template')

@section('content')
    <div class="container py-4">

        <h3 class="mb-3">Daftar Order Tersedia</h3>

        {{-- Notifikasi --}}
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Jika driver sedang mengerjakan order --}}
        @if ($currentOrder)
            <div class="alert alert-info">
                Anda sedang mengerjakan order #{{ $currentOrder->id }}.
                <a href="{{ route('driver.active') }}" class="btn btn-sm btn-primary ms-2">Lihat Order</a>
            </div>
        @endif

        {{-- Jika tidak online --}}
        @if ($orders->isEmpty())
            <div class="text-center py-5">
                <h5>Tidak ada order baru.</h5>
                <p>Pastikan Anda sedang online agar bisa menerima order.</p>
            </div>
        @else
            <div class="list-group mt-3">
                @foreach ($orders as $order)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Order #{{ $order->id }}</h5>
                            <p class="mb-1">
                                Pelanggan: <strong>{{ $order->customer->name }}</strong><br>
                                Laundry: <strong>{{ $order->laundry->name }}</strong><br>
                                Total: <strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong>
                            </p>
                        </div>

                        <form action="{{ route('driver.orders.take', $order->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-success">Ambil Order</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
@endsection
