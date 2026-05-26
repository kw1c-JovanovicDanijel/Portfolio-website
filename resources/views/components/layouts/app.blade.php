<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<!-- Navbar -->
<x-navbar />

<!-- Main content -->
<main>
    {{ $slot }}
</main>

<!-- Footer -->
<x-footer />

</body>
</html>
