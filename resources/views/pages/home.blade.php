@extends('layouts.main')

@section('content')

{{-- 🌸 HERO SECTION --}}
<section class="text-center mb-5 py-5 px-3 rounded-4 shadow-sm"
    style="background: linear-gradient(135deg, #ffe6f0 0%, #fff8fb 100%);">
    <h1 class="fw-bold display-5 text-purple mb-3">Selamat Datang di Bouquet App 🌷</h1>
    <p class="text-muted fs-5">Temukan bunga segar dan rangkaian indah untuk setiap momen berharga.</p>
    <a href="{{ route('shop') }}" class="btn btn-primary mt-3 px-4 py-2">Belanja Sekarang</a>
</section>

{{-- 💮 CATEGORY SECTION --}}
<section class="mb-5">
    <h2 class="text-center fw-bold mb-4">Kategori Bunga</h2>
    <div class="row text-center">
        @php
            $categories = [
                ['name' => 'Romantis', 'image' => 'assets/img/cat-romantis.jpg'],
                ['name' => 'Ulang Tahun', 'image' => 'assets/img/cat-ulangtahun.jpg'],
                ['name' => 'Wisuda', 'image' => 'assets/img/cat-wisuda.jpg'],
                ['name' => 'Duka Cita', 'image' => 'assets/img/cat-dukacita.jpg'],
                ['name' => 'Hari Ibu', 'image' => 'assets/img/cat-hariibu.jpg'],
            ];
        @endphp

        @foreach($categories as $cat)
            <div class="col-6 col-md-3 mb-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <img src="{{ asset($cat['image']) }}" class="card-img-top rounded-top-4" style="height: 180px; object-fit: cover;">
                    <div class="card-body py-3">
                        <h6 class="fw-semibold text-purple">{{ $cat['name'] }}</h6>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- 🌺 FEATURED PRODUCTS --}}
<section class="mt-5">
    <h2 class="text-center fw-bold mb-4">Rangkaian Bunga Pilihan 💐</h2>
    <div class="row">
        @foreach($products as $product)
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                <div class="card text-center border-0 shadow-sm rounded-4 h-100">
                    <img src="{{ asset($product['image']) }}" class="card-img-top rounded-top-4" style="height: 220px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="fw-semibold text-purple">{{ $product['name'] }}</h6>
                        <p class="text-muted mb-2">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
                        <form method="POST" action="{{ route('cart.add', $product['id']) }}">
                            @csrf
                            <button class="btn btn-primary btn-sm px-3">Tambah ke Keranjang</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

@endsection
