<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(["resources/css/app.css", "resources/js/app.js"])
    <title>{{ $title }}</title>
</head>
<body>
    <main class="flex flex-col justify-center items-center pt-4">
        @yield('content')
    </main>
</body>
</html>