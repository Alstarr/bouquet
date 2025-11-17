@extends('layouts.main')

@section('content')
<div class="text-center mb-5">
    <h1 class="fw-bold mb-3">Hubungi Kami 🌺</h1>
    <p class="text-muted fs-5">Kami senang mendengar kabar dari Anda! Silakan hubungi kami melalui kontak di bawah ini.</p>
</div>

<div class="row justify-content-center mb-5">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 rounded-4 p-4">
            <h5 class="fw-bold mb-3 text-purple">Informasi Kontak</h5>
            <p><strong>📍 Alamat:</strong> Jl. Melati No. 88, Bandung, Indonesia</p>
            <p><strong>📞 Telepon:</strong> +62 812-3456-7890</p>
            <p><strong>📧 Email:</strong> <a href="mailto:info@bouquetapp.com">info@bouquetapp.com</a></p>
            <p><strong>📸 Instagram:</strong> <a href="https://instagram.com/bouquetapp" target="_blank">@bouquetapp</a></p>
        </div>
    </div>
</div>

{{-- 🌍 GOOGLE MAPS EMBED --}}
<div class="text-center">
    <h4 class="fw-bold mb-4">Temukan Kami di Peta</h4>
    <div class="ratio ratio-16x9 shadow-sm rounded-4 overflow-hidden" style="max-width: 800px; margin: 0 auto;">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3952.8586781824597!2d107.60981077588758!3d-6.914744967724787!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e6377b1a7a01%3A0x3a6e69ecb1cdd52!2sBandung%2C%20Kota%20Bandung%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1709900000000!5m2!1sid!2sid"
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>
@endsection
