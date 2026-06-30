{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SiAkad' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-gray-50 antialiased">

    @include('layouts.sidebar')

    @include('layouts.navigation')

    <main class="md:ml-60 pt-16 md:pt-20 min-h-screen">
        <div class="p-4 md:p-8">
            {{ $slot }}
        </div>
    </main>

</body>
</html>