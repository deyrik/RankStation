<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset("css/app.css") }}">

    <title>{{ $title }}</title>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('times.index') }}">Times</a>
        <a class="navbar-brand" href="{{ route('tecnicos.index') }}">Técnicos</a>
        @auth()
            <a class="navbar-brand" href="{{ route('logout') }}">Logout</a>
        @endauth
        @guest()
            <a class="navbar-brand" href="{{ route('login') }}">Login</a>
        @endguest
    </div>
</nav>
    <div class="container">
        <h1>{{ $title }}</h1>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @isset($mensagem)
            <div class="alert alert-success">
                {{ $mensagem }}
            </div>
        @endisset
        {{ $slot }}
    </div>
</body>
</html>
