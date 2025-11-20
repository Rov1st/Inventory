{{-- resources/views/layout/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="bg-gray-100">

    {{-- Header --}}
    @include('layout.navbar')

    <div class="flex">
        {{-- Sidebar --}}
        @include('layout.sidebar')

        {{-- Main Content --}}
        <main class="flex-1 p-8 min-h-screen">
            @yield('content')
        </main>
    </div>

    {{-- Footer --}}
    @include('layout.footer')

</body>

</html>
