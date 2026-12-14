<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Online Store')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>
<body>

    <nav class="navbar navbar-expand navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                Online Store
            </a>

            <div class="navbar-nav">
               <a class="nav-link" href="{{ route('home') }}">Home</a>
               <a class="nav-link" href="{{ route('products.index') }}">Products</a>
               <a class="nav-link" href="{{ route('about') }}">About</a>
               
            </div>
        </div>
    </nav>

    <header class="bg-success text-white text-center py-4">
        <h1>@yield('header', 'Online Store')</h1>
    </header>

    <main class="container my-5">
        @yield('content')
    </main>

    <footer class="bg-dark text-white text-center py-3">
        <p class="mb-0">© Online Store - Laravel</p>
    </footer>
<script src="{{ mix('js/app.js') }}" defer></script>
</body>
</html>