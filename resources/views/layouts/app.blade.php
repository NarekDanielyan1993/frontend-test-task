<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test task</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="relative">
        <img src="/images/background.png" 
             class="fixed inset-0 w-full h-full -z-10" 
             alt="Background banner"
        >
        <div class="container-layout">
            <x-header />
    
            <main>
                @yield('content')
            </main>

            <x-footer />
        </div>
    </body>
</html>
