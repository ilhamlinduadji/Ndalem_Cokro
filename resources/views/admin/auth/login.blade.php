<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin · Ndalem Cokro</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="login-page">
    <main class="login-card">
        <a class="login-brand" href="{{ route('admin.login') }}">
            <span>Ndalem Cokro</span>
            <small>GUEST HOUSE BANYURADEN</small>
        </a>
        <h1>Login Admin</h1>
        <p class="login-intro">Masuk untuk mengelola reservasi dan ketersediaan rumah.</p>

        @if ($errors->any())
            <div class="alert alert-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}" class="form-stack">
            @csrf
            <label for="identifier">Username atau email</label>
            <input id="identifier" name="identifier" type="text" value="{{ old('identifier') }}" autocomplete="username" required autofocus>
            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <button type="submit" class="button button-primary button-wide">Masuk ke Dashboard</button>
        </form>
        <p class="login-foot">Akses hanya untuk administrator Ndalem Cokro.</p>
    </main>
</body>
</html>
