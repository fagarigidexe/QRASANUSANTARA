<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <div class="app-container">

        <!-- HEADER -->
        @include('layout.header')

        <!-- CONTENT -->
        <main class="main-content">
            @yield('content')
        </main>

        <!-- FOOTER -->
        @include('layout.footer')

    </div>

</body>

</html>
