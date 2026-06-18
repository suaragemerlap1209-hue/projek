<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pizza Shop Delivery')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-[#111111] text-white overflow-x-hidden">

    {{-- Navbar Component --}}
    <x-navbar />

    {{-- Konten tiap halaman --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer Component --}}
    <x-footer />

</body>
</html>