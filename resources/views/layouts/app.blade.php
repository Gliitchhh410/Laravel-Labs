<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 1</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-mono p-8">
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @yield('content')
    </main>
</body>
</html>