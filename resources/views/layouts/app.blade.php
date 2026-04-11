{{-- ? layouts.app --}}
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
    <title>@yield('title', 'Tuan Baji Portfolio')</title>
</head>

<body class="bg-neo-gray text-neo-dark1 font-mono min-h-screen flex flex-col selection:bg-neo-green selection:text-neo-dark1">

    @include('components.layout.navbar')

    <main class="grow container mx-auto p-8">
        @yield('content')
    </main>

    @include('components.layout.footer')

</body>
</html>