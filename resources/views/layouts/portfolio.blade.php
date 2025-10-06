<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('portfolio.home') }}">Johnree's Portfolio</a>
        </div>
    </nav>

    <main style="margin-top: 80px;">
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <p>© {{ date('Y') }} by {{ $portfolio['name'] ?? 'Johnree Mathew Go' }}. Built with ❤️ and Laravel {{ app()->version() }}</p>
        </div>
    </footer>
</body>
</html>
