<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title ?? 'Page Title' }}</title>
</head>

<body>
      <!-- Sticky Navbar -->
    @include('common.navbar')

    <!-- Main content -->
    <main class="pt-16">
        <div class="max-w-7xl mx-auto p-4">
            <div class="h-screen">{{ $slot }}</div>
        </div>
    </main>
</body>

</html>
