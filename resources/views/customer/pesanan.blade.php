@extends('customer.template')

@section('content')
    <div class="container py-4">
        <h3 class="mb-4">Daftar Pesanan Anda</h3>

        @php
            // Ambil semua order user yang sudah checkout
            $orders = \App\Models\Order::where('customer_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->with('items')
                ->get();
        @endphp

        @if ($orders->isEmpty())
            <div class="alert alert-info">Belum ada pesanan.</div>
        @else
            @foreach ($orders as $order)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <h5 class="card-title">Order ID: {{ $order->midtrans_order_id }}</h5>
                            <span
                                class="badge bg-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'paid' ? 'success' : 'secondary') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                        <p><strong>Alamat:</strong> {{ $order->address }}</p>
                        <p><strong>Catatan:</strong> {{ $order->note }}</p>
                        <p><strong>Ongkir:</strong> Rp{{ number_format($order->ongkir) }}</p>
                        <p><strong>Total Harga Laundry:</strong> Rp{{ number_format($order->total_price - $order->ongkir) }}
                        </p>

                        <hr>
                        <h6>Detail Item:</h6>
                        @foreach ($order->items as $item)
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ $item->item_name }} ({{ $item->jumlah_kg }} kg)</span>
                                <span>Rp{{ number_format($item->price) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection
