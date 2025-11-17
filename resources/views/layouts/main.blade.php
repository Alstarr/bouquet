<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bouquet App 🌸</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff8fb;
        }
        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
            color: #4b2e83;
        }
        .navbar {
            background-color: #ffe6f0;
        }
        .navbar a {
            color: #4b2e83 !important;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #e48fb1;
            border: none;
        }
        .btn-primary:hover {
            background-color: #d06a95;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        footer {
            background-color: #4b2e83;
            color: white;
            padding: 20px 0;
        }
    </style>
</head>
<body>

    @include('partials.header')

    <main class="container py-5">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
