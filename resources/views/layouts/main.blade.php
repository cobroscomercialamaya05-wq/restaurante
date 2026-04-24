<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>The Alazan Griller</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

@include('layouts.navigation')

<main class="min-h-screen fade-in">
    @yield('content')
</main>

</body>
</html>