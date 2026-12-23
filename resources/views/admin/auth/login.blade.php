<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#111110">
    <title>Masuk — SSST Coffee Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
<main class="auth">
    <div class="auth__card">
        <div class="auth__brand">
            <img src="{{ asset('images/logo.png') }}" alt="SSST Coffee">
        </div>
        <h1 class="auth__title">Masuk ke dashboard.</h1>
        <p class="auth__sub">Kelola menu, merch, outlet, pesanan, dan analytics SSST Coffee.</p>

        @if ($errors->any())
            <div class="alert alert--error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <label class="check auth__remember">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span>Ingat saya di perangkat ini</span>
            </label>
            <button type="submit" class="btn btn--primary auth__submit">Masuk</button>
        </form>

        <a class="auth__back" href="{{ route('home') }}">← Kembali ke website</a>
    </div>
</main>
</body>
</html>
