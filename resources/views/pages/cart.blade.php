@extends('layouts.main')

@section('content')
<div class="text-center mb-5">
    <h1 class="fw-bold">Keranjang Belanja 🛒</h1>
    <p class="text-muted">Lihat bunga yang sudah kamu pilih.</p>
</div>

@if(empty($cart))
    <div class="text-center">
        <p>Keranjang kamu masih kosong 🌷</p>
        <a href="{{ route('shop') }}" class="btn btn-primary mt-3">Belanja Sekarang</a>
    </div>
@else
<div class="table-responsive">
    <table class="table align-middle">
        <thead class="table-light">
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($cart as $id => $item)
                @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                <tr>
                    <td>
                        <img src="{{ asset($item['image']) }}" width="60" class="rounded me-2">
                        {{ $item['name'] }}
                    </td>
                    <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.remove', $id) }}">
                            @csrf
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="table-light">
            <tr>
                <th colspan="3" class="text-end">Total Keseluruhan:</th>
                <th>Rp {{ number_format($total, 0, ',', '.') }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>
</div>
@endif
@endsection
