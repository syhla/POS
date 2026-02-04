<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'POS App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex flex-col">

    <div class="content p-7 flex-grow">
        @yield('content')
    </div>    

    <footer class="bg-gradient-to-r from-red-600 to-yellow-400 py-4">
        <div class="text-center text-white text-sm">
            <p>© 2025 Haifa Syahla.</p>
        </div>
    </footer>

</body>

</html>
