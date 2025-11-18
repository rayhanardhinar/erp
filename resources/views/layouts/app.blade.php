<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERP Sistem</title>
    @vite('resources/css/app.css')
</head>

<body>
    <div class="flex min-h-screen bg-gray-50">

        @include('components.sidebar')

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-8">

            @yield('content')

        </main>
    </div>
</body>

</html>