<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    {{-- icons --}}
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">

    @yield('header')

</head>

<body>
  

    <main class="container main-container my-5">
        @yield('content')

        <!-- Global Toast Container -->
        <div class="toast-container position-fixed bottom-0 end-0 p-3" >
            <!-- Toasts will be dynamically appended here via JavaScript -->
        </div>
    </main>

    {{-- footer --}}
    {{-- align to end of page --}}
    <footer class="footer mt-auto py-3">
        <div class="container text-center">
            <span class="text-muted">© {{ date('Y') }} Designed by Daniel Rodriguez.</span>
        </div>
    </footer>

</body>


</html>
