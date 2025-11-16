<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title','Toko Bouquet')</title>
  <link rel="icon" href="{{ asset('img/logo.png') }}" />
  {{-- Vite --}}
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="font-inter bg-base text-textDark antialiased">

  {{-- Navbar --}}
  @include('components.navbar')

  {{-- Main content --}}
  <main>
    @yield('content')
  </main>

  {{-- Footer --}}
  @include('components.footer')

</body>
</html>
