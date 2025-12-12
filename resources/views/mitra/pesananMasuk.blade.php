@extends('mitra.layout.template')

@section('content')
<div class="container py-4">
    <h3 class="mb-4">Data Pesanan Masuk</h3>

    <table id="mitraTable" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Kode Order</th>
                <th>Customer</th>
                <th>Total Harga</th>
                <th>Ongkir</th>
                <th>Status</th>
                <th>Catatan</th>
                <th>Item</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $o)
                <tr>
                    <td>{{ $o->midtrans_order_id }}</td>

                    <td>
                        {{ $o->customer->name }}<br>
                        <small>{{ $o->customer->phone }}</small>
                    </td>

                    <td>Rp {{ number_format($o->total_price, 0, ',', '.') }}</td>

                    <td>Rp {{ number_format($o->ongkir, 0, ',', '.') }}</td>

                    <td>
                        <span class="badge bg-primary">{{ ucfirst($o->status) }}</span>
                    </td>

                    <td>{{ $o->note }}</td>

                    <td>
                        <ul class="mb-0">
                            @foreach ($o->items as $i)
                                <li>{{ $i->item_name }} - *{{ $i->quantity }}</li>
                            @endforeach
                        </ul>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

