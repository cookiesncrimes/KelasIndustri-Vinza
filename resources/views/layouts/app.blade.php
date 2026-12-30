
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Apotekin')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('partials.navbar')

    <div class="app-layout">

        @include('partials.sidebar')

        <div class="main-area">
            <main class="page-content">
                @yield('content')
            </main>

            @include('partials.footer')
        </div>

    </div>

</body>
</html>
