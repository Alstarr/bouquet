@extends('layouts.main')

@section('content')
<div class="text-center mb-5">
    <h1 class="fw-bold">Koleksi Bunga Kami 💐</h1>
    <p class="text-muted">Pilih dari berbagai bouquet cantik untuk hadiah terbaik.</p>
</div>

<div class="row">
    @foreach($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card text-center p-2">
                <img src="{{ asset($product['image']) }}" class="card-img-top rounded-3" alt="{{ $product['name'] }}">
                <div class="card-body">
                    <h5>{{ $product['name'] }}</h5>
                    <p class="text-muted">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
                    <form method="POST" action="{{ route('cart.add', $product['id']) }}">
                        @csrf
                        <button class="btn btn-primary px-4">Tambah ke Keranjang</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
