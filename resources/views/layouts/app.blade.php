<!DOCTYPE html>
<html>
<head>
    <title>Dundee United FC</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @vite(['resources/css/app.css'])
</head>
<body>

<header>
    <h1>Dundee United FC</h1>
</header>

<main>
    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }}
</footer>

</body>
</html>
