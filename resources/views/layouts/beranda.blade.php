<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'QRASANUSANTARA') }} - @yield('title')</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/logo1.png') }}">

    @stack('styles')
</head>

<body>
    <div class="app-container">
        @include('layout.header')

        <main class="main-content">
            @yield('content')
        </main>
    </div>
</body>

</html>
